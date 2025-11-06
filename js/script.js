// Delete blog function
async function deleteBlog(blogId) {
    if (!confirm('Are you sure you want to delete this blog? This action cannot be undone.')) {
        return;
    }

    const messageDiv = document.getElementById('message');
    
    try {
        const formData = new FormData();
        formData.append('blog_id', blogId);
        
        const response = await fetch('api/delete_blog.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            if (messageDiv) {
                messageDiv.className = 'message success';
                messageDiv.textContent = data.message + ' Redirecting...';
            }
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 1500);
        } else {
            if (messageDiv) {
                messageDiv.className = 'message error';
                messageDiv.textContent = data.message;
            } else {
                alert(data.message);
            }
        }
    } catch (error) {
        if (messageDiv) {
            messageDiv.className = 'message error';
            messageDiv.textContent = 'An error occurred while deleting the blog.';
        } else {
            alert('An error occurred while deleting the blog.');
        }
    }
}

// Auto-hide messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const messages = document.querySelectorAll('.message.success, .message.error');
    messages.forEach(message => {
        if (message.textContent.trim()) {
            setTimeout(() => {
                message.style.display = 'none';
            }, 5000);
        }
    });
});

// Form validation helper
function validateForm(formElement) {
    const inputs = formElement.querySelectorAll('input[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.style.borderColor = '#e74c3c';
        } else {
            input.style.borderColor = '#ddd';
        }
    });

    return isValid;
}

// Add input event listeners to remove error styling
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.style.borderColor = '#ddd';
            }
        });
    });
});