// Animations and preview for auth pages
document.addEventListener('DOMContentLoaded', function() {
    // Multi-step registration logic
    var step1 = document.getElementById('register-step-1');
    var step2 = document.getElementById('register-step-2');
    var nextBtn = document.getElementById('next-step');
    var prevBtn = document.getElementById('prev-step');
    var form = document.getElementById('register-form');

    if (nextBtn && step1 && step2) {
    nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Next button clicked');
        // Basic validation for step 1
        var name = form.querySelector('input[name="name"]');
        var email = form.querySelector('input[name="email"]');
        var password = form.querySelector('input[name="password"]');
        var role = form.querySelector('select[name="role"]');
        var valid = true;
        if (!name.value.trim()) { name.classList.add('is-invalid'); valid = false; } else { name.classList.remove('is-invalid'); }
        if (!email.value.trim()) { email.classList.add('is-invalid'); valid = false; } else { email.classList.remove('is-invalid'); }
        if (!password.value.trim()) { password.classList.add('is-invalid'); valid = false; } else { password.classList.remove('is-invalid'); }
        if (!role.value) { role.classList.add('is-invalid'); valid = false; } else { role.classList.remove('is-invalid'); }
        if (!valid) {
            console.log('Validation failed');
            return;
        }
        console.log('Switching to step 2');
        // Remove required from step 1 fields, add to step 2 if needed
        var step1Fields = step1.querySelectorAll('input, select, textarea');
        var step2Fields = step2.querySelectorAll('input, select, textarea');
        step1Fields.forEach(f => f.removeAttribute('required'));
        step2Fields.forEach(f => f.removeAttribute('required'));
        step1.style.display = 'none';
        step2.style.display = 'block';
    });
    // Ensure step 2 is hidden on load
    step2.style.display = 'none';
    step1.style.display = 'block';
}
    if (prevBtn && step1 && step2) {
    prevBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Remove required from step 2 fields, add to step 1 if needed
        var step1Fields = step1.querySelectorAll('input, select, textarea');
        var step2Fields = step2.querySelectorAll('input, select, textarea');
        step2Fields.forEach(f => f.removeAttribute('required'));
        step1Fields.forEach(f => {
            if (["name","email","password"].includes(f.name) || f.name==="role") f.setAttribute('required','required');
        });
        step2.style.display = 'none';
        step1.style.display = 'block';
    });
}

    // Profile image preview for signup
    var profileInput = document.querySelector('input[type="file"][name="profile_image"]');
    var preview = document.getElementById('profile-img-preview');
    var icon = document.getElementById('profile-img-icon');
    if (profileInput && preview && icon) {
        profileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    icon.style.display = 'none';
                    preview.classList.add('fade-in');
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                preview.src = '';
                preview.style.display = 'none';
                icon.style.display = 'block';
            }
        });
    }

    // Center the auth card on the page
    var authSection = document.querySelector('.auth-section');
    if (authSection) {
        authSection.style.display = 'flex';
        authSection.style.justifyContent = 'center';
        authSection.style.alignItems = 'center';
        authSection.style.minHeight = '100vh';
        authSection.style.background = '#f8f9fa';
    }
});
