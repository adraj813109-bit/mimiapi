<?php?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Recommendations API</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Book Recommender</h1>
            <p>Search for books by genre using our API</p>
        </header>

        <main>
            <!-- Search Form -->
            <form id="searchForm" class="search-form">
                <label for="genre">Choose a genre:</label>
                <select id="genre" name="genre" required>
                    <option value="">-- Select --</option>
                    <option value="fantasy">Fantasy</option>
                    <option value="memoir">Memoir</option>
                    <option value="mystery">Mystery</option>
                    <option value="sci-fi">Sci-Fi</option>
                    <option value="thriller">Thriller</option>
                </select>
                <button type="submit">Find Books</button>
            </form>
            <div id="loading" class="loading" style="display: none;">
            </div>
            <div id="results"></div>
        </main>
    </div>
    <script>
        const form = document.getElementById('searchForm');
        const resultsDiv = document.getElementById('results');
        const loadingDiv = document.getElementById('loading');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const genre = document.getElementById('genre').value;

            // Show loading, hide results
            loadingDiv.style.display = 'block';
            resultsDiv.innerHTML = '';
            try {
                // Call the API endpoint
                const response = await fetch('api/recommend.php?genre=' + encodeURIComponent(genre));
                
                // Parse JSON
                const data = await response.json();

                // Check if the API call was successful
                if (!data.success) {
                    resultsDiv.innerHTML = `<div class="error">${data.message}</div>`;
                    return;
                }
                // Build HTML from the response
                let html = `<div class="results-header">
                    <h2>Books in "${data.genre}"</h2>
                    <p>${data.message}</p>
                </div>`;
                html += '<div class="books-grid">';
                data.data.forEach(book => {
                    html += `
                        <div class="book-card">
                            <h3>${escapeHtml(book.title)}</h3>
                            <p><strong>Author:</strong> ${escapeHtml(book.author)}</p>
                            <p><strong>Genre:</strong> ${escapeHtml(book.genre)}</p>
                        </div>
                    `;
                });
                html += '</div>';

                resultsDiv.innerHTML = html;

            } catch (error) {
                // Show friendly error if the API call fails
                resultsDiv.innerHTML = `<div class="error">⚠️ Error: ${escapeHtml(error.message)}</div>`;
            } finally {
                // Always hide loading
                loadingDiv.style.display = 'none';
            }
        });

        // Helper function to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
    <!--piyushk64695@gmail.com-->
</body>
</html>