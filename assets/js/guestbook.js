
(() => {
    const form = document.getElementById('guestbook-form');
    if (!form) return;

    const ratingInput = document.getElementById('rating-input');
    const ratingValue = document.getElementById('rating-value');
    const stars = [...document.querySelectorAll('.rating-star')];
    const feedback = document.getElementById('form-feedback');
    const submitButton = form.querySelector('[type="submit"]');

    function setRating(value) {
        ratingInput.value = String(value);
        ratingValue.textContent = `${value} / 5`;

        stars.forEach(star => {
            const selected = Number(star.dataset.rating) <= value;
            star.classList.toggle('is-selected', selected);
            star.setAttribute(
                'aria-pressed',
                String(Number(star.dataset.rating) === value)
            );
        });
    }

    stars.forEach(star => {
        star.addEventListener('click', () => {
            setRating(Number(star.dataset.rating));
        });
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();

        feedback.textContent = '';

        if (!form.reportValidity()) return;

        submitButton.disabled = true;
        submitButton.querySelector('span').textContent = 'Submitting...';

        try {
            const response = await fetch(
                window.GUESTBOOK_CONFIG.submitUrl,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        csrf_token: window.GUESTBOOK_CONFIG.csrfToken,
                        name: form.elements.name.value.trim(),
                        position: form.elements.position.value.trim(),
                        company: form.elements.company.value.trim(),
                        relationship: form.elements.relationship.value,
                        rating: Number(ratingInput.value),
                        review: form.elements.review.value.trim(),
                        linkedin: form.elements.linkedin.value.trim(),
                        website: form.elements.website.value
                    })
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Submission failed.');
            }

            const list = document.getElementById('reviews-list');
            document.getElementById('empty-reviews')?.remove();

            const article = document.createElement('article');
            article.className = 'review-item';

            const starsDisplay = document.createElement('div');
            starsDisplay.className = 'review-stars';
            starsDisplay.textContent =
                '★'.repeat(result.review.rating) +
                '☆'.repeat(5 - result.review.rating);

            const quote = document.createElement('blockquote');
            quote.textContent = result.review.review;

            const person = document.createElement('div');
            person.className = 'review-person';

            const details = document.createElement('div');

            const name = document.createElement('strong');
            name.textContent = result.review.name;

            const position = document.createElement('p');
            position.textContent =
                result.review.position +
                (result.review.company ? ' · ' + result.review.company : '');

            const relationship = document.createElement('span');
            relationship.className = 'relationship-tag';
            relationship.textContent = result.review.relationship;

            details.append(name, position, relationship);
            person.append(details);

            article.append(starsDisplay, quote, person);
            list.prepend(article);

            const count = list.querySelectorAll('.review-item').length;
            document.getElementById('review-count').textContent =
                `${count} ${count === 1 ? 'review' : 'reviews'}`;

            form.reset();
            setRating(5);

            feedback.className = 'form-feedback is-success';
            feedback.textContent = 'Thank you! Your review has been published.';

        } catch (error) {
            console.error(error);
            feedback.className = 'form-feedback is-error';
            feedback.textContent = error.message;
        } finally {
            submitButton.disabled = false;
            submitButton.querySelector('span').textContent = 'Submit review';
        }
    });

    setRating(5);
    console.log('Guestbook JavaScript initialized successfully.');
})();
