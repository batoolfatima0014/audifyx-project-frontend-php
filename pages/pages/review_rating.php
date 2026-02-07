<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review & Rating | One Music</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f8f9fa;
            color: #333;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #1c1c1c;
        }

        .header h1 {
            color: #1c1c1c;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 1.1rem;
        }

        .content-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 50px;
        }

        .media-info {
            flex: 1;
            min-width: 300px;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }

        .media-info h2 {
            color: #1c1c1c;
            margin-bottom: 20px;
            font-size: 1.8rem;
            border-bottom: 2px solid #1c1c1c;
            padding-bottom: 10px;
        }

        .media-details {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .media-cover {
            width: 150px;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            border: 3px solid #1c1c1c;
        }

        .media-text h3 {
            font-size: 1.5rem;
            margin-bottom: 8px;
            color: #222;
        }

        .media-text p {
            color: #666;
            margin-bottom: 5px;
        }

        .review-section {
            flex: 2;
            min-width: 300px;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }

        .section-title {
            color: #1c1c1c;
            font-size: 1.8rem;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1c1c1c;
        }

        /* Rating Section */
        .rating-container {
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .rating-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: #333;
            font-size: 1.3rem;
        }

        .rating-title i {
            color: #ffc107;
        }

        .stars {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }

        .star {
            font-size: 2.2rem;
            color: #ddd;
            cursor: pointer;
            transition: all 0.2s;
        }

        .star:hover {
            transform: scale(1.1);
        }

        .star.active {
            color: #ffc107;
        }

        .rating-value {
            color: #ffc107;
            font-size: 1.2rem;
            margin-top: 10px;
            font-weight: bold;
        }

        .rating-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit {
            background: #1c1c1c;
            color: white;
        }

        .btn-submit:hover {
            background: #333;
            transform: translateY(-2px);
        }

        .btn-update {
            background: #ff9800;
            color: white;
        }

        .btn-update:hover {
            background: #e68900;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background: #d32f2f;
            transform: translateY(-2px);
        }

        /* Review Section */
        .review-form {
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #333;
            font-size: 1rem;
            resize: vertical;
            transition: border 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #1c1c1c;
            box-shadow: 0 0 5px rgba(28, 28, 28, 0.2);
        }

        /* Existing Reviews */
        .existing-reviews {
            margin-top: 40px;
        }

        .review-card {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #1c1c1c;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reviewer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1c1c1c;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .reviewer-name {
            font-weight: bold;
            color: #222;
        }

        .review-date {
            color: #666;
            font-size: 0.9rem;
        }

        .review-rating {
            color: #ffc107;
            font-size: 1rem;
        }

        .review-text {
            color: #444;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .review-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-edit {
            background: #555;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-edit:hover {
            background: #666;
        }

        .message {
            padding: 12px;
            border-radius: 5px;
            margin: 15px 0;
            text-align: center;
            font-weight: bold;
            display: none;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .user-name-input {
            margin-bottom: 20px;
        }

        .user-name-input input {
            width: 100%;
            padding: 10px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #333;
            font-size: 1rem;
        }

        /* Navigation */
        .back-to-album {
            margin-bottom: 20px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1c1c1c;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border: 1px solid #1c1c1c;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: #1c1c1c;
            color: white;
        }

        @media (max-width: 768px) {
            .content-wrapper {
                flex-direction: column;
            }
            
            .rating-actions, .review-actions {
                flex-wrap: wrap;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .media-details {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Back to Album -->
        <div class="back-to-album">
            <a href="albums-store.html" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Albums
            </a>
        </div>

        <div class="header">
            <h1><i class="fas fa-star"></i> Review & Rating</h1>
            <p>Share your thoughts and rate this album</p>
        </div>

        <div class="content-wrapper">
            <!-- Media Information -->
            <div class="media-info">
                <h2><i class="fas fa-music"></i> Album Details</h2>
                <div class="media-details">
                    <img src="img/bg-img/a1.jpg" alt="Album Cover" class="media-cover">
                    <div class="media-text">
                        <h3>Misfit</h3>
                        <p><strong>Artist:</strong> Talwinder</p>
                        <p><strong>Release Year:</strong> 2023</p>
                        <p><strong>Genre:</strong> Pop, Rock</p>
                        <p><strong>Tracks:</strong> 12</p>
                    </div>
                </div>
                <p>This album features a unique blend of pop and rock music, showcasing Talwinder's versatile vocal range and musical creativity.</p>
            </div>

            <!-- Review & Rating Section -->
            <div class="review-section">
                <!-- User Name Input -->
                <div class="user-name-input">
                    <h3 class="section-title"><i class="fas fa-user"></i> Your Name</h3>
                    <input type="text" id="userName" placeholder="Enter your name to post reviews" value="">
                    <small style="color: #666; display: block; margin-top: 5px;">Your name will be displayed with your reviews</small>
                </div>

                <!-- Rating Section -->
                <div class="rating-container">
                    <h3 class="section-title"><i class="fas fa-star-half-alt"></i> Rating</h3>
                    
                    <div class="rating-title">
                        <i class="fas fa-star"></i>
                        <span>Rate this album:</span>
                    </div>
                    
                    <div class="stars" id="starRating">
                        <!-- Stars will be added by JavaScript -->
                    </div>
                    
                    <div class="rating-value" id="ratingText">Your rating: <span id="selectedRating">0</span> / 5</div>
                    
                    <div class="rating-actions">
                        <button class="btn btn-submit" id="submitRating">
                            <i class="fas fa-paper-plane"></i> Submit Rating
                        </button>
                        <button class="btn btn-update" id="updateRating" style="display: none;">
                            <i class="fas fa-edit"></i> Update Rating
                        </button>
                        <button class="btn btn-delete" id="deleteRating" style="display: none;">
                            <i class="fas fa-trash"></i> Delete Rating
                        </button>
                    </div>
                </div>

                <!-- Review Form -->
                <div class="review-form">
                    <h3 class="section-title"><i class="fas fa-comment-dots"></i> Write Your Review</h3>
                    
                    <div id="message" class="message"></div>
                    
                    <form id="reviewForm">
                        <div class="form-group">
                            <label for="reviewText"><i class="fas fa-pen"></i> Your Review</label>
                            <textarea id="reviewText" class="form-control" rows="5" placeholder="Write your review here... (Minimum 20 characters)"></textarea>
                            <small style="color: #666;">Characters: <span id="charCount">0</span></small>
                        </div>
                        
                        <div class="rating-actions">
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-paper-plane"></i> Submit Review
                            </button>
                            <button type="button" class="btn btn-update" id="updateReview" style="display: none;">
                                <i class="fas fa-edit"></i> Update Review
                            </button>
                            <button type="button" class="btn btn-delete" id="deleteReview" style="display: none;">
                                <i class="fas fa-trash"></i> Delete Review
                            </button>
                            <button type="button" class="btn" id="cancelEdit" style="background: #666; color: white; display: none;">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Existing Reviews -->
                <div class="existing-reviews">
                    <h3 class="section-title"><i class="fas fa-comments"></i> User Reviews</h3>
                    
                    <div id="reviewsContainer">
                        <!-- Reviews will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ================== USER NAME SYSTEM ==================
        const userNameInput = document.getElementById('userName');
        
        // Load saved user name
        function loadUserName() {
            const savedName = localStorage.getItem('currentUserName');
            if (savedName) {
                userNameInput.value = savedName;
                localStorage.setItem('currentUser', savedName);
            } else {
                // Set default name
                userNameInput.value = "Music Lover";
                localStorage.setItem('currentUser', "Music Lover");
            }
        }
        
        // Save user name when changed
        userNameInput.addEventListener('change', function() {
            const name = userNameInput.value.trim();
            if (name !== '') {
                localStorage.setItem('currentUserName', name);
                localStorage.setItem('currentUser', name);
                showMessage('Name updated successfully!', 'success');
            }
        });
        
        // ================== RATING SYSTEM ==================
        let currentUserRating = 0;
        let currentReviewId = null;
        
        // Create stars for rating
        const starRating = document.getElementById('starRating');
        const selectedRating = document.getElementById('selectedRating');
        
        for (let i = 1; i <= 5; i++) {
            const star = document.createElement('span');
            star.className = 'star';
            star.innerHTML = '<i class="fas fa-star"></i>';
            star.dataset.value = i;
            
            star.addEventListener('click', function() {
                setRating(i);
            });
            
            starRating.appendChild(star);
        }
        
        function setRating(rating) {
            currentUserRating = rating;
            selectedRating.textContent = rating;
            
            // Update star colors
            const stars = document.querySelectorAll('.star');
            stars.forEach(star => {
                if (parseInt(star.dataset.value) <= rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
            
            // Show appropriate buttons
            const userMediaId = getCurrentUserMediaId();
            const savedRating = localStorage.getItem(`rating_${userMediaId}`);
            
            if (savedRating) {
                document.getElementById('submitRating').style.display = 'none';
                document.getElementById('updateRating').style.display = 'flex';
                document.getElementById('deleteRating').style.display = 'flex';
            } else {
                document.getElementById('submitRating').style.display = 'flex';
                document.getElementById('updateRating').style.display = 'none';
                document.getElementById('deleteRating').style.display = 'none';
            }
        }
        
        // Generate unique ID for current media
        function getCurrentUserMediaId() {
            const currentUser = localStorage.getItem('currentUser') || 'Music Lover';
            return `${currentUser}_misfit_album`;
        }
        
        // Load existing rating from localStorage
        function loadUserRating() {
            const userMediaId = getCurrentUserMediaId();
            const savedRating = localStorage.getItem(`rating_${userMediaId}`);
            if (savedRating) {
                currentUserRating = parseInt(savedRating);
                setRating(currentUserRating);
            }
        }
        
        // Submit Rating
        document.getElementById('submitRating').addEventListener('click', function() {
            if (currentUserRating === 0) {
                showMessage('Please select a rating first!', 'error');
                return;
            }
            
            const userMediaId = getCurrentUserMediaId();
            localStorage.setItem(`rating_${userMediaId}`, currentUserRating);
            showMessage(`You have submitted ${currentUserRating} star rating!`, 'success');
            
            document.getElementById('submitRating').style.display = 'none';
            document.getElementById('updateRating').style.display = 'flex';
            document.getElementById('deleteRating').style.display = 'flex';
        });
        
        // Update Rating
        document.getElementById('updateRating').addEventListener('click', function() {
            if (currentUserRating === 0) {
                showMessage('Please select a new rating first!', 'error');
                return;
            }
            
            const userMediaId = getCurrentUserMediaId();
            localStorage.setItem(`rating_${userMediaId}`, currentUserRating);
            showMessage(`Your rating has been updated: ${currentUserRating} stars`, 'success');
        });
        
        // Delete Rating
        document.getElementById('deleteRating').addEventListener('click', function() {
            const userMediaId = getCurrentUserMediaId();
            localStorage.removeItem(`rating_${userMediaId}`);
            currentUserRating = 0;
            setRating(0);
            
            document.getElementById('submitRating').style.display = 'flex';
            document.getElementById('updateRating').style.display = 'none';
            document.getElementById('deleteRating').style.display = 'none';
            
            showMessage('Your rating has been deleted', 'success');
        });
        
        // ================== REVIEW SYSTEM ==================
        const reviewText = document.getElementById('reviewText');
        const charCount = document.getElementById('charCount');
        const reviewForm = document.getElementById('reviewForm');
        const updateReviewBtn = document.getElementById('updateReview');
        const deleteReviewBtn = document.getElementById('deleteReview');
        const cancelEditBtn = document.getElementById('cancelEdit');
        const reviewsContainer = document.getElementById('reviewsContainer');
        
        // Character count for review
        reviewText.addEventListener('input', function() {
            const count = reviewText.value.length;
            charCount.textContent = count;
            
            if (count < 20) {
                charCount.style.color = '#f44336';
            } else {
                charCount.style.color = '#4caf50';
            }
        });
        
        // Load existing reviews from localStorage
        function loadReviews() {
            const reviews = JSON.parse(localStorage.getItem('albumReviews')) || [];
            const currentUser = localStorage.getItem('currentUser') || 'Music Lover';
            
            reviewsContainer.innerHTML = '';
            
            if (reviews.length === 0) {
                reviewsContainer.innerHTML = '<p style="text-align: center; color: #666;">No reviews yet. Be the first to review!</p>';
                return;
            }
            
            reviews.forEach((review, index) => {
                const reviewCard = document.createElement('div');
                reviewCard.className = 'review-card';
                
                const isCurrentUser = review.user === currentUser;
                
                reviewCard.innerHTML = `
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">${review.user.charAt(0).toUpperCase()}</div>
                            <div>
                                <div class="reviewer-name">${review.user}</div>
                                <div class="review-date">${review.date}</div>
                            </div>
                        </div>
                        <div class="review-rating">${'★'.repeat(review.rating)}${'☆'.repeat(5-review.rating)}</div>
                    </div>
                    <div class="review-text">${review.text}</div>
                    ${isCurrentUser ? `
                    <div class="review-actions">
                        <button class="btn-edit edit-review-btn" data-index="${index}">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn-edit delete-review-btn" data-index="${index}" style="background: #f44336;">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                    ` : ''}
                `;
                
                reviewsContainer.appendChild(reviewCard);
            });
            
            // Add event listeners to edit/delete buttons
            document.querySelectorAll('.edit-review-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    editReview(index);
                });
            });
            
            document.querySelectorAll('.delete-review-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    deleteReview(index);
                });
            });
        }
        
        // Submit new review
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const review = reviewText.value.trim();
            const currentUser = localStorage.getItem('currentUser') || 'Music Lover';
            
            if (review.length < 20) {
                showMessage('Review must be at least 20 characters long!', 'error');
                return;
            }
            
            const reviews = JSON.parse(localStorage.getItem('albumReviews')) || [];
            const currentDate = new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            const userMediaId = getCurrentUserMediaId();
            const userRating = localStorage.getItem(`rating_${userMediaId}`) || currentUserRating || 5;
            
            const newReview = {
                user: currentUser,
                text: review,
                date: currentDate,
                rating: parseInt(userRating)
            };
            
            reviews.unshift(newReview);
            localStorage.setItem('albumReviews', JSON.stringify(reviews));
            
            showMessage('Your review has been submitted!', 'success');
            reviewText.value = '';
            charCount.textContent = '0';
            
            // Reset form state
            updateReviewBtn.style.display = 'none';
            deleteReviewBtn.style.display = 'none';
            cancelEditBtn.style.display = 'none';
            document.querySelector('#reviewForm button[type="submit"]').style.display = 'flex';
            
            loadReviews();
        });
        
        // Edit existing review
        function editReview(index) {
            const reviews = JSON.parse(localStorage.getItem('albumReviews')) || [];
            const review = reviews[index];
            
            reviewText.value = review.text;
            charCount.textContent = review.text.length;
            currentReviewId = index;
            
            // Show edit buttons
            document.querySelector('#reviewForm button[type="submit"]').style.display = 'none';
            updateReviewBtn.style.display = 'flex';
            deleteReviewBtn.style.display = 'flex';
            cancelEditBtn.style.display = 'flex';
            
            showMessage('You are now editing your review', 'success');
        }
        
        // Update review
        updateReviewBtn.addEventListener('click', function() {
            const review = reviewText.value.trim();
            
            if (review.length < 20) {
                showMessage('Review must be at least 20 characters long!', 'error');
                return;
            }
            
            const reviews = JSON.parse(localStorage.getItem('albumReviews')) || [];
            
            if (currentReviewId !== null && reviews[currentReviewId]) {
                reviews[currentReviewId].text = review;
                reviews[currentReviewId].rating = currentUserRating || reviews[currentReviewId].rating;
                localStorage.setItem('albumReviews', JSON.stringify(reviews));
                
                showMessage('Review updated successfully!', 'success');
                
                // Reset form
                reviewText.value = '';
                charCount.textContent = '0';
                currentReviewId = null;
                
                updateReviewBtn.style.display = 'none';
                deleteReviewBtn.style.display = 'none';
                cancelEditBtn.style.display = 'none';
                document.querySelector('#reviewForm button[type="submit"]').style.display = 'flex';
                
                loadReviews();
            }
        });
        
        // Delete review
        deleteReviewBtn.addEventListener('click', function() {
            if (currentReviewId !== null) {
                const reviews = JSON.parse(localStorage.getItem('albumReviews')) || [];
                reviews.splice(currentReviewId, 1);
                localStorage.setItem('albumReviews', JSON.stringify(reviews));
                
                showMessage('Review deleted successfully!', 'success');
                
                // Reset form
                reviewText.value = '';
                charCount.textContent = '0';
                currentReviewId = null;
                
                updateReviewBtn.style.display = 'none';
                deleteReviewBtn.style.display = 'none';
                cancelEditBtn.style.display = 'none';
                document.querySelector('#reviewForm button[type="submit"]').style.display = 'flex';
                
                loadReviews();
            }
        });
        
        // Cancel edit
        cancelEditBtn.addEventListener('click', function() {
            reviewText.value = '';
            charCount.textContent = '0';
            currentReviewId = null;
            
            updateReviewBtn.style.display = 'none';
            deleteReviewBtn.style.display = 'none';
            cancelEditBtn.style.display = 'none';
            document.querySelector('#reviewForm button[type="submit"]').style.display = 'flex';
            
            showMessage('Edit mode cancelled', 'success');
        });
        
        // Show message
        function showMessage(text, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = text;
            messageDiv.className = `message ${type}`;
            messageDiv.style.display = 'block';
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }
        
        // Initialize
        window.onload = function() {
            loadUserName();
            loadUserRating();
            loadReviews();
            
            // Add some sample reviews if none exist
            if (!localStorage.getItem('albumReviews')) {
                const sampleReviews = [
                    {
                        user: 'John Smith',
                        text: 'Amazing album! Talwinder has truly outdone himself. Every track is unique and memorable.',
                        date: 'March 15, 2024',
                        rating: 5
                    },
                    {
                        user: 'Emma Watson',
                        text: 'Great blend of pop and rock. The production quality is excellent. Highly recommended!',
                        date: 'March 10, 2024',
                        rating: 4
                    }
                ];
                localStorage.setItem('albumReviews', JSON.stringify(sampleReviews));
                loadReviews();
            }
        };
    </script>
</body>
</html>