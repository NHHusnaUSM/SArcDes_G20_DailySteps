
document.addEventListener('DOMContentLoaded', function () {

    const roleInputs = document.querySelectorAll(
        'input[name="role"]'
    );

    const teacherSelection = document.getElementById(
        'teacherSelection'
    );

    const teacherDropdown = document.getElementById(
        'assigned_teacher_id'
    );

    const disabilitySelection = document.getElementById(
        'disabilitySelection'
    );

    function updateRegistrationForm() {

        const selectedRole = document.querySelector(
            'input[name="role"]:checked'
        );

        if (!selectedRole) return;

        const isLearner = selectedRole.value === 'learner';

        // Teacher selection
        teacherSelection.style.display = isLearner
            ? 'block'
            : 'none';

        teacherDropdown.required = isLearner;

        // Disability selection
        disabilitySelection.style.display = isLearner
            ? 'block'
            : 'none';

        // Clear learner-specific fields for teachers
        if (!isLearner) {

            teacherDropdown.value = '';

            document.querySelectorAll(
                'input[name="disability_types[]"]'
            ).forEach(function (checkbox) {

                checkbox.checked = false;

            });

        }

    }

    roleInputs.forEach(function (input) {

        input.addEventListener('change', updateRegistrationForm);

    });

    updateRegistrationForm();

});
