// Tab switching functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons and panes
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanes.forEach(pane => pane.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Show corresponding tab pane
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // Get all the necessary DOM elements
    const editProfileBtn = document.getElementById('edit-profile-btn');
    const editProfileModal = document.getElementById('edit-profile-modal');
    const closeModalBtn = document.getElementById('close-modal');
    const cancelEditBtn = document.getElementById('cancel-edit');
    const saveProfileBtn = document.getElementById('save-profile');
    const profileUpload = document.getElementById('profile-upload');
    const profilePreview = document.getElementById('profile-preview');
    const orderDetailsModal = document.getElementById('order-details-modal');
    const closeOrderDetailsBtn = document.getElementById('close-order-details');

    // Function to close modal
    function closeModal() {
        editProfileModal.classList.remove('active');
    }

    // Edit Profile Button Click
    if (editProfileBtn) {
        editProfileBtn.addEventListener('click', function() {
            // Populate form with current values
            document.getElementById('name').value = document.getElementById('profile-name').textContent;
            document.getElementById('email').value = document.getElementById('profile-email').textContent;
            document.getElementById('contact').value = document.getElementById('profile-contact').textContent;
            profilePreview.src = document.getElementById('profile-image').src;
            
            // Show modal
            editProfileModal.classList.add('active');
        });
    }

    // Profile Image Upload
    if (profileUpload) {
        profileUpload.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreview.src = e.target.result;
                    document.getElementById('profile-image').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Save Profile Button Click
    if (saveProfileBtn) {
        saveProfileBtn.addEventListener('click', function() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const contact = document.getElementById('contact').value;
            
            fetch('../php/update_profile.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `username=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(contact)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Update profile information on page
                    document.getElementById('profile-name').textContent = name;
                    document.getElementById('profile-email').textContent = email;
                    document.getElementById('profile-contact').textContent = contact;
                    
                    alert(data.message);
                    closeModal();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the profile');
            });
        });
    }

    // Modal Close Buttons
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeModal);
    if (closeOrderDetailsBtn) {
        closeOrderDetailsBtn.addEventListener('click', function() {
            orderDetailsModal.classList.remove('active');
        });
    }

    // Close modals when clicking outside
    if (editProfileModal) {
        editProfileModal.addEventListener('click', function(event) {
            if (event.target === editProfileModal) {
                closeModal();
            }
        });
    }

    if (orderDetailsModal) {
        orderDetailsModal.addEventListener('click', function(event) {
            if (event.target === orderDetailsModal) {
                orderDetailsModal.classList.remove('active');
            }
        });
    }

    // Load initial profile data
    loadProfileData();
});

// Function to load profile data from localStorage
function loadProfileData() {
    const savedData = localStorage.getItem('profileData');
    if (savedData) {
        const profileData = JSON.parse(savedData);
        
        const profileName = document.getElementById('profile-name');
        const profileEmail = document.getElementById('profile-email');
        const profileContact = document.getElementById('profile-contact');
        const profileImage = document.getElementById('profile-image');

        if (profileName) profileName.textContent = profileData.name || "User Name";
        if (profileEmail) profileEmail.textContent = profileData.email || "user@example.com";
        if (profileContact) profileContact.textContent = profileData.contact || "000-000-0000";
        if (profileImage) {
            profileImage.src = profileData.image && profileData.image !== "undefined"
                ? profileData.image
                : "../img/placeholder.jpg";
        }
    }
}

