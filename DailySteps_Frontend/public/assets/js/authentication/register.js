document.addEventListener('DOMContentLoaded', function () {
    const roles = document.querySelectorAll('input[name="role"]');
    const selection = document.getElementById('teacherSelection');
    const disabilities = document.getElementById('disabilitySelection');
    const teacherFields = document.getElementById('teacherFields');
    const dropdown = document.getElementById('assigned_teacher_id');

    function updateRegistrationForm() {
        const learner = document.querySelector('input[name="role"]:checked')?.value === 'learner';
        selection.hidden = !learner;
        disabilities.hidden = !learner;
        dropdown.disabled = !learner;
        dropdown.required = learner;
        disabilities.querySelectorAll('input').forEach(input => {
            input.disabled = !learner;
        });

        teacherFields.hidden = learner;
        teacherFields.querySelectorAll('input').forEach(input => {
            input.disabled = learner;
            input.required = !learner;
        });
    }

    roles.forEach(input => input.addEventListener('change', updateRegistrationForm));
    window.addEventListener('pageshow', updateRegistrationForm);
    updateRegistrationForm();
});
