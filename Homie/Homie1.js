// Toggle follow button
function toggleFollow(btn, userId) {
    // Send AJAX request to follow.php
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "follow.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    
    xhr.onreadystatechange = function() {
        if (this.readyState === XMLHttpRequest.DONE && this.status === 200) {
            const response = JSON.parse(this.responseText);
            
            if (response.status === 'success') {
                if (btn.classList.contains('following')) {
                    btn.classList.remove('following');
                    btn.textContent = 'Follow';
                    showNotification('You unfollowed ' + btn.parentElement.querySelector('.profile-name').textContent);
                } else {
                    btn.classList.add('following');
                    btn.textContent = 'Following';
                    showNotification('You are now following ' + btn.parentElement.querySelector('.profile-name').textContent);
                }
                
                // Update follower count
                const statsElement = btn.parentElement.querySelector('.profile-stats');
                const currentStats = statsElement.textContent;
                const followerCount = currentStats.match(/([\d,]+) followers/)[1];
                const newCount = response.action === 'followed' ? 
                    parseInt(followerCount.replace(/,/g, '')) + 1 : 
                    parseInt(followerCount.replace(/,/g, '')) - 1;
                
                statsElement.textContent = statsElement.textContent.replace(
                    /([\d,]+) followers/, 
                    new Intl.NumberFormat().format(newCount) + ' followers'
                );
            }
        }
    };
    
    const action = btn.classList.contains('following') ? 'unfollow' : 'follow';
    xhr.send("user_id=" + userId + "&action=" + action);
}

// Show notification
function showNotification(message) {
    const notification = document.getElementById('notification');
    const notificationText = document.getElementById('notification-text');
    
    notificationText.textContent = message;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Search functionality
function performSearch() {
    const searchTerm = document.querySelector('.search-input').value.toLowerCase();
    const profileCards = document.querySelectorAll('.profile-card');
    
    // Send AJAX request to search.php
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "search.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    
    xhr.onreadystatechange = function() {
        if (this.readyState === XMLHttpRequest.DONE && this.status === 200) {
            const response = JSON.parse(this.responseText);
            
            if (response.status === 'success') {
                profileCards.forEach(card => {
                    const userId = card.getAttribute('data-user-id');
                    if (response.results.includes(parseInt(userId))) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
        }
    };
    
    xhr.send("search_term=" + encodeURIComponent(searchTerm));
}

// Trending tag search
function searchTrending(tag) {
    document.querySelector('.search-input').value = tag;
    performSearch();
}

// Initialize with some followed accounts
window.onload = function() {
    // Any initialization code can go here
};