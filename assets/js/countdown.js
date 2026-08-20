/**
 * Special Offers Flash Deals Countdown Timer
 */

document.addEventListener('DOMContentLoaded', function () {
	const countdownElements = document.querySelectorAll('[data-countdown]');

	if (countdownElements.length === 0) {
		return;
	}

	function updateCountdowns() {
		const now = Math.floor(Date.now() / 1000);

		countdownElements.forEach(element => {
			const targetTimestamp = parseInt(element.getAttribute('data-countdown'), 10);
			const timerDisplay = element.querySelector('.countdown-timer-display');

			if (!targetTimestamp || isNaN(targetTimestamp)) {
				if (timerDisplay) timerDisplay.textContent = 'Special Deal';
				return;
			}

			const timeRemaining = targetTimestamp - now;

			if (timeRemaining <= 0) {
				if (timerDisplay) timerDisplay.textContent = 'Offer Expired';
				return;
			}

			const days = Math.floor(timeRemaining / (3600 * 24));
			const hours = Math.floor((timeRemaining % (3600 * 24)) / 3600);
			const minutes = Math.floor((timeRemaining % 3600) / 60);
			const seconds = Math.floor(timeRemaining % 60);

			let formattedTime = '';
			if (days > 0) {
				formattedTime += days + 'd ';
			}
			formattedTime += String(hours).padStart(2, '0') + 'h : ';
			formattedTime += String(minutes).padStart(2, '0') + 'm : ';
			formattedTime += String(seconds).padStart(2, '0') + 's';

			if (timerDisplay) {
				timerDisplay.textContent = formattedTime;
			}
		});
	}

	updateCountdowns();
	setInterval(updateCountdowns, 1000);
});
