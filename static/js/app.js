// Simple warm-particle background animation for the white-orange theme
(() => {
	const canvas = document.getElementById('bgCanvas');
	if (!canvas) return;
	const ctx = canvas.getContext('2d');

	let width = 0;
	let height = 0;
	const particles = [];
	const PARTICLE_COUNT = 40;

	function resize() {
		width = canvas.width = window.innerWidth;
		height = canvas.height = window.innerHeight;
	}

	window.addEventListener('resize', resize);
	resize();

	function rand(min, max) { return Math.random() * (max - min) + min; }

	function createParticle() {
		return {
			x: rand(0, width),
			y: rand(height, height + 200),
			r: rand(8, 36),
			speed: rand(0.15, 0.9),
			alpha: rand(0.05, 0.22),
			drift: rand(-0.3, 0.3),
			hue: rand(20, 35) // warm orange hues
		};
	}

	for (let i = 0; i < PARTICLE_COUNT; i++) particles.push(createParticle());

	function draw() {
		ctx.clearRect(0, 0, width, height);

		// subtle gradient overlay
		const g = ctx.createLinearGradient(0, 0, 0, height);
		g.addColorStop(0, 'rgba(255,250,247,0.45)');
		g.addColorStop(1, 'rgba(255,247,240,0.7)');
		ctx.fillStyle = g;
		ctx.fillRect(0, 0, width, height);

		for (let p of particles) {
			p.y -= p.speed;
			p.x += p.drift * 0.25;
			p.alpha -= 0.0005 * p.speed;

			if (p.y + p.r < -50 || p.alpha <= 0) {
				Object.assign(p, createParticle());
				p.y = height + rand(0, 120);
			}

			const gradient = ctx.createRadialGradient(p.x, p.y, p.r * 0.15, p.x, p.y, p.r);
			gradient.addColorStop(0, `hsla(${p.hue},100%,70%, ${Math.min(0.25, p.alpha * 1.2)})`);
			gradient.addColorStop(1, `hsla(${p.hue},90%,50%, ${Math.min(0.05, p.alpha)})`);

			ctx.beginPath();
			ctx.fillStyle = gradient;
			ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
			ctx.fill();
		}
	}

	let rafId;
	function loop() {
		draw();
		rafId = requestAnimationFrame(loop);
	}

	loop();

	// Clean up on unload
	window.addEventListener('beforeunload', () => {
		cancelAnimationFrame(rafId);
		window.removeEventListener('resize', resize);
	});
})();

// Small UX: Add click feedback for Add to Basket buttons
(function () {
	document.addEventListener('click', (e) => {
		const btn = e.target.closest('.btn-primary');
		if (!btn) return;
		btn.classList.add('clicked');
		setTimeout(() => btn.classList.remove('clicked'), 350);
	});
})();
