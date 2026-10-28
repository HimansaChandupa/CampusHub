
document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const token = document.body.dataset.adminCsrf || "";
    const $ = (id) => document.getElementById(id);

    let students = [];

    const titles = {
        "add-event": "Add New Events",
        announcement: "Add Announcement",
        students: "Student Records",
        events: "Events & Activities",
        registrations: "Manage Registrations",
        media: "Media Library",
        content: "Website Content",
        organisation: "Organisation Information"
    };

    // Display messages
    function message(text, ok = false) {
        const el = $("panel-message");

        if (!el) return;

        el.textContent = text;
        el.style.color = ok ? "#15803d" : "#b91c1c";
    }

    // API request helper
    async function api(url, options = {}) {
        const response = await fetch(url, {
            credentials: "same-origin",
            ...options
        });

        const raw = await response.text();

        let result;

        try {
            result = JSON.parse(raw);
        } catch {
            throw new Error(
                "Invalid server response. Check PHP errors."
            );
        }

        if (!response.ok || result.ok !== true) {
            throw new Error(
                result.message || "Request failed."
            );
        }

        return result.data;
    }

    // Create table cell
    function td(row, value) {
        const cell = document.createElement("td");

        cell.textContent = value ?? "";
        row.appendChild(cell);

        return cell;
    }

    // Display student records
    function renderStudents() {
        const body = $("student-rows");
        const search = $("student-search");

        if (!body || !search) return;

        body.replaceChildren();

        const term = search.value.trim().toLowerCase();

        const filtered = students.filter((student) =>
            [
                student.fullname,
                student.studentId,
                student.institute,
                student.email,
                student.mobile
            ].some((value) =>
                String(value ?? "")
                    .toLowerCase()
                    .includes(term)
            )
        );

        if (filtered.length === 0) {
            const row = document.createElement("tr");
            td(row, "No students found").colSpan = 6;
            body.appendChild(row);
            return;
        }

        for (const student of filtered) {
            const row = document.createElement("tr");

            for (const key of [
                "studentId",
                "fullname",
                "institute",
                "email",
                "mobile"
            ]) {
                td(row, student[key]);
            }

            const actions = td(row, "");

            const edit = document.createElement("button");
            edit.type = "button";
            edit.className = "btn btn-sm btn-outline-primary me-2";
            edit.textContent = "Edit";

            edit.addEventListener("click", () => {
                editStudent(student);
            });

            const del = document.createElement("button");
            del.type = "button";
            del.className = "btn btn-sm btn-outline-danger";
            del.textContent = "Delete";

            del.addEventListener("click", () => {
                deleteStudent(student);
            });

            actions.append(edit, del);
            body.appendChild(row);
        }
    }

    // Load students from database
    async function loadStudents() {
        try {
            const data = await api(
                "studentProcess.php?action=list"
            );

            students = Array.isArray(data) ? data : [];

            renderStudents();
            message("");

        } catch (error) {
            message(error.message);
        }
    }

    // Edit student
    function editStudent(student) {
        const form = $("student-edit-form");
        const modal = $("studentEditModal");

        if (!form || !modal) {
            message("Student edit form not found.");
            return;
        }

        const fields = [
            "id",
            "fullname",
            "studentId",
            "institute",
            "email",
            "mobile",
            "dateOfBirth",
            "gender_id"
        ];

        for (const key of fields) {
            const input = form.elements.namedItem(key);

            if (input) {
                input.value = student[key] ?? "";
            }
        }

        bootstrap.Modal
            .getOrCreateInstance(modal)
            .show();
    }

    // Delete student
    async function deleteStudent(student) {
        const confirmed = confirm(
            `Delete ${student.fullname} (${student.studentId})?\n\n` +
            "This also removes their student login account."
        );

        if (!confirmed) return;

        const formData = new FormData();

        formData.append("action", "delete");
        formData.append("id", student.id);
        formData.append("csrf", token);

        try {
            await api("studentProcess.php", {
                method: "POST",
                body: formData
            });

            await loadStudents();
            message("Student deleted successfully.", true);

        } catch (error) {
            message(error.message);
        }
    }

    // Update student details
    const studentEditForm = $("student-edit-form");

    if (studentEditForm) {
        studentEditForm.addEventListener(
            "submit",
            async (event) => {
                event.preventDefault();

                const formElement = event.currentTarget;
                const submitButton = formElement.querySelector(
                    'button[type="submit"]'
                );

                if (submitButton?.disabled) return;
                if (submitButton) submitButton.disabled = true;

                const formData = new FormData(formElement);

                formData.append("action", "update");
                formData.append("csrf", token);

                try {
                    await api("studentProcess.php", {
                        method: "POST",
                        body: formData
                    });

                    bootstrap.Modal
                        .getOrCreateInstance(
                            $("studentEditModal")
                        )
                        .hide();

                    await loadStudents();

                    message(
                        "Student updated successfully.",
                        true
                    );

                } catch (error) {
                    message(error.message);

                } finally {
                    if (submitButton) {
                        submitButton.disabled = false;
                    }
                }
            }
        );
    }

    // Student search
    $("student-search")?.addEventListener(
        "input",
        renderStudents
    );

    $("refresh-students")?.addEventListener(
        "click",
        loadStudents
    );

    // ANNOUNCEMENT FORM - FIXED
    const announcementForm = $("announcement-form");

    if (announcementForm) {
        announcementForm.addEventListener(
            "submit",
            async (event) => {
                event.preventDefault();

                // Save reference before await
                const formElement = event.currentTarget;

                const saveButton = formElement.querySelector(
                    'button[type="submit"]'
                );

                // Prevent duplicate submissions
                if (formElement.dataset.submitting === "true") {
                    return;
                }

                formElement.dataset.submitting = "true";

                if (saveButton) {
                    saveButton.disabled = true;
                    saveButton.textContent = "Saving...";
                }

                const formData = new FormData(formElement);

                formData.append(
                    "action",
                    "announcement"
                );

                formData.append("csrf", token);

                try {
                    await api("adminContentProcess.php", {
                        method: "POST",
                        body: formData
                    });

                    // FIX: use saved form reference
                    formElement.reset();

                    message(
                        "Announcement saved successfully!",
                        true
                    );

                } catch (error) {
                    message(error.message);

                } finally {
                    formElement.dataset.submitting = "false";

                    if (saveButton) {
                        saveButton.disabled = false;
                        saveButton.textContent =
                            "Save Announcement";
                    }
                }
            }
        );
    }

    // Load events
    async function loadEvents() {
        try {
            const rows = await api(
                "adminContentProcess.php?action=events"
            );

            const body = $("event-rows");

            if (!body) return;

            body.replaceChildren();

            if (!Array.isArray(rows) || rows.length === 0) {
                const row = document.createElement("tr");

                td(row, "No events found").colSpan = 4;

                body.appendChild(row);
                message("");
                return;
            }

            for (const event of rows) {
                const row = document.createElement("tr");

                for (const key of [
                    "event_title",
                    "event_date",
                    "event_d"
                ]) {
                    td(row, event[key]);
                }

                const imageCell = td(row, "");

                if (event.event_image) {
                    const link = document.createElement("a");

                    link.href = event.event_image;
                    link.textContent = "View image";
                    link.target = "_blank";
                    link.rel = "noopener noreferrer";

                    imageCell.appendChild(link);

                } else {
                    imageCell.textContent = "No image";
                }

                body.appendChild(row);
            }

            message("");

        } catch (error) {
            message(error.message);
        }
    }

    // CONTROL CENTER NAVIGATION
    function openPanel(key) {
        const panel = $(`panel-${key}`);
        const workspace = $("admin-workspace");

        if (!panel || !workspace) {
            message("Requested panel was not found.");
            console.error("Missing panel:", key);
            return;
        }

        // Hide all panels
        document.querySelectorAll(".admin-panel")
            .forEach((element) => {
                const active = element === panel;

                element.classList.toggle(
                    "d-none",
                    !active
                );

                element.hidden = !active;
            });

        // Update active button
        document.querySelectorAll(
            ".admin-action[data-panel]"
        ).forEach((button) => {
            button.classList.toggle(
                "active",
                button.dataset.panel === key
            );
        });

        // Update title
        const title = $("panel-title");

        if (title) {
            title.textContent = titles[key] || "Workspace";
        }

        message("");

        // Show workspace
        workspace.classList.remove("d-none");
        workspace.hidden = false;
        workspace.style.display = "block";

        // Load data
        if (key === "students") {
            loadStudents();
        }

        if (key === "events") {
            loadEvents();
        }

        // Scroll to selected panel
        workspace.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }

    // Handle Control Center button clicks
    document.addEventListener("click", (event) => {
        const button = event.target.closest(
            ".admin-action[data-panel]"
        );

        if (!button) return;

        event.preventDefault();

        openPanel(button.dataset.panel);
    });

    // Quick Action button
    const quickAction = $("quick-action-btn");

    if (quickAction) {
        quickAction.addEventListener("click", () => {
            openPanel("add-event");

            setTimeout(() => {
                $("eventTitle")?.focus();
            }, 300);
        });
    }

});
