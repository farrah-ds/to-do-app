document.addEventListener('DOMContentLoaded', function() {
    const profileForm = document.getElementById('profileForm');
    const avatarOptions = document.querySelectorAll('input[name="avatar"]');
    
    loadProfileData();

    avatarOptions.forEach(option => {
        option.addEventListener('change', function() {
            document.querySelectorAll('.avatar-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            this.closest('.avatar-option').classList.add('selected');
        });
    });
    
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileSave);
    }
});

async function loadProfileData() {
    try {
        const response = await fetch('api/profile.php?action=get');
        const data = await response.json();
        if (data.success && data.profile) {
            document.getElementById('full_name').value = data.profile.full_name;
            document.getElementById('position').value = data.profile.position;
            
            const avatarToSelect = document.querySelector(`input[name="avatar"][value="${data.profile.avatar}"]`);
            if (avatarToSelect) {
                avatarToSelect.checked = true;
                avatarToSelect.closest('.avatar-option').classList.add('selected');
            }
        }
    } catch (error) {
        console.error('Failed to load profile data:', error);
    }
}

async function handleProfileSave(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    const fullName = formData.get('full_name');
    const position = formData.get('position');
    const avatar = formData.get('avatar');
    
    if (!fullName || !position || !avatar) {
        showAlert('All fields are required', 'error');
        return;
    }
    
    const params = new URLSearchParams();
    params.append('action', 'save');
    params.append('full_name', fullName);
    params.append('position', position);
    params.append('avatar', avatar);
    
    try {
        const response = await fetch('api/profile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: params
        });
        const data = await response.json();
        
        if (data.success) {
            showNotification(`Welcome Back ${data.name}, Let's Get Productive!`);
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 2000);
        } else {
            showAlert(data.message, 'error');
        }
    } catch (error) {
        showAlert('Profile save failed. Please try again.', 'error');
    }
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);

    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}