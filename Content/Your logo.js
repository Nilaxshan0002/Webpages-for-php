// Handle image upload and preview
document.getElementById('imageUpload').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        // Check if file is an image
        if (!file.type.match('image.*')) {
            showModal('Error', 'Please select an image file (JPEG, PNG, GIF, etc.)');
            return;
        }
        
        // Check file size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            showModal('Error', 'Please select an image smaller than 5MB');
            return;
        }
        
        const reader = new FileReader();
        const preview = document.getElementById('imagePreview');
        
        reader.onload = function(e) {
            preview.style.backgroundImage = `url(${e.target.result})`;
            preview.style.display = 'block';
            
            // Hide the default placeholder elements
            document.getElementById('placeholderIcon').style.display = 'none';
            document.getElementById('placeholderText').style.display = 'none';
            
            // Show remove button
            document.getElementById('removeImageBtn').style.display = 'block';
            
            // Change upload button text
            document.querySelector('.upload-btn').innerText = 'Change Image';
            
            // Submit the form to upload the image to server
            document.getElementById('uploadForm').submit();
        };
        
        reader.readAsDataURL(file);
    }
});

// Handle image removal
document.getElementById('removeImageBtn').addEventListener('click', function() {
    const preview = document.getElementById('imagePreview');
    preview.style.backgroundImage = '';
    preview.style.display = 'none';
    
    // Show the default placeholder elements
    document.getElementById('placeholderIcon').style.display = 'block';
    document.getElementById('placeholderText').style.display = 'block';
    
    // Hide remove button
    this.style.display = 'none';
    
    // Reset upload button text
    document.querySelector('.upload-btn').innerText = 'Upload Image';
    
    // Clear the file input
    document.getElementById('imageUpload').value = '';
    
    // Send request to remove image from server
    fetch('upload.php?action=remove')
        .then(response => response.json())
        .then(data => {
            if (data.status !== 'success') {
                console.error('Error removing image:', data.message);
            }
        })
        .catch(error => console.error('Error:', error));
});

// Add some interactive effects to text sections
const textSections = document.querySelectorAll('.text-section');

textSections.forEach(section => {
    section.addEventListener('mouseenter', () => {
        section.style.boxShadow = '0 8px 20px rgba(0, 0, 0, 0.15)';
    });
    
    section.addEventListener('mouseleave', () => {
        section.style.boxShadow = '0 4px 10px rgba(0, 0, 0, 0.1)';
    });
});

// Animate the QR code on hover
const qrCode = document.querySelector('.qr-code');

qrCode.addEventListener('mouseenter', () => {
    qrCode.style.transform = 'scale(1.05)';
    qrCode.style.transition = 'transform 0.3s ease';
});

qrCode.addEventListener('mouseleave', () => {
    qrCode.style.transform = 'scale(1)';
});

// Modal functions
function showModal(title, message) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('infoModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('infoModal').style.display = 'none';
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const modal = document.getElementById('infoModal');
    if (event.target === modal) {
        closeModal();
    }
});

// Check if there's a previously uploaded image
document.addEventListener('DOMContentLoaded', function() {
    // Check if there's a saved image in localStorage
    const savedImage = localStorage.getItem('uploadedImage');
    if (savedImage) {
        const preview = document.getElementById('imagePreview');
        preview.style.backgroundImage = `url(${savedImage})`;
        preview.style.display = 'block';
        
        // Hide the default placeholder elements
        document.getElementById('placeholderIcon').style.display = 'none';
        document.getElementById('placeholderText').style.display = 'none';
        
        // Show remove button
        document.getElementById('removeImageBtn').style.display = 'block';
        
        // Change upload button text
        document.querySelector('.upload-btn').innerText = 'Change Image';
    }
});