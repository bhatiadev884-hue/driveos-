document.addEventListener('DOMContentLoaded', () => {
    // --- 1. Custom Cursor Logic ---
    const cursor = document.querySelector('.custom-cursor');
    const follower = document.querySelector('.custom-cursor-follower');
    let mouseX = 0, mouseY = 0;
    let cursorX = 0, cursorY = 0;
    let followerX = 0, followerY = 0;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
    });

    const updateCursor = () => {
        // Smooth interpolation
        cursorX += (mouseX - cursorX) * 0.2;
        cursorY += (mouseY - cursorY) * 0.2;
        followerX += (mouseX - followerX) * 0.1;
        followerY += (mouseY - followerY) * 0.1;

        if (cursor) cursor.style.transform = `translate3d(${cursorX - 12}px, ${cursorY - 12}px, 0)`;
        if (follower) follower.style.transform = `translate3d(${followerX - 22}px, ${followerY - 22}px, 0)`;

        requestAnimationFrame(updateCursor);
    };
    updateCursor();

    // --- 2. Three.js v2 (Magnetic Physics) ---
    const canvas = document.getElementById('hero-canvas');
    if (canvas) {
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

        const particlesGeometry = new THREE.BufferGeometry();
        const count = 3000;
        const positions = new Float32Array(count * 3);
        const originalPositions = new Float32Array(count * 3);

        for (let i = 0; i < count * 3; i++) {
            const val = (Math.random() - 0.5) * 12;
            positions[i] = val;
            originalPositions[i] = val;
        }

        particlesGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const particlesMaterial = new THREE.PointsMaterial({
            size: 0.007,
            color: '#00f2ff',
            transparent: true,
            blending: THREE.AdditiveBlending,
            opacity: 0.6
        });

        const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
        scene.add(particlesMesh);

        camera.position.z = 5;

        const animate = () => {
            requestAnimationFrame(animate);
            const time = Date.now() * 0.0005;

            // Mouse Repel Physics
            const posAttr = particlesGeometry.attributes.position;
            const mx = (mouseX / window.innerWidth - 0.5) * 10;
            const my = -(mouseY / window.innerHeight - 0.5) * 10;

            for (let i = 0; i < count; i++) {
                const ix = i * 3;
                const iy = i * 3 + 1;
                const iz = i * 3 + 2;

                // Return to home position
                posAttr.array[ix] += (originalPositions[ix] - posAttr.array[ix]) * 0.02;
                posAttr.array[iy] += (originalPositions[iy] - posAttr.array[iy]) * 0.02;

                // Pulse effect
                posAttr.array[iz] = originalPositions[iz] + Math.sin(time + i) * 0.2;

                // Repel logic
                const dx = posAttr.array[ix] - mx;
                const dy = posAttr.array[iy] - my;
                const dist = Math.sqrt(dx * dx + dy * dy);

                if (dist < 1.5) {
                    const force = (1.5 - dist) / 1.5;
                    posAttr.array[ix] += dx * force * 0.2;
                    posAttr.array[iy] += dy * force * 0.2;
                }
            }
            posAttr.needsUpdate = true;
            renderer.render(scene, camera);
        };
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    }

    // --- 3. Magnetic & Tilt Effects ---
    const magneticBtns = document.querySelectorAll('.btn-accent, .navbar-brand');
    magneticBtns.forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            gsap.to(btn, { x: x * 0.4, y: y * 0.4, duration: 0.3, ease: 'power2.out' });
        });
        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.3)' });
        });
    });

    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / 15;
            const rotateY = (centerX - x) / 15;
            
            gsap.to(card, {
                rotateX: rotateX,
                rotateY: rotateY,
                transformPerspective: 1000,
                duration: 0.4,
                ease: 'power2.out'
            });
        });
        card.addEventListener('mouseleave', () => {
            gsap.to(card, { rotateX: 0, rotateY: 0, duration: 0.8, ease: 'elastic.out(1, 0.3)' });
        });
    });

    // --- 4. Hover Scale for Links ---
    const links = document.querySelectorAll('a, button');
    links.forEach(link => {
        link.addEventListener('mouseenter', () => {
            gsap.to(follower, { scale: 2, backgroundColor: 'rgba(0, 242, 255, 0.1)', duration: 0.3 });
            gsap.to(cursor, { scale: 0.5, duration: 0.3 });
        });
        link.addEventListener('mouseleave', () => {
            gsap.to(follower, { scale: 1, backgroundColor: 'transparent', duration: 0.3 });
            gsap.to(cursor, { scale: 1, duration: 0.3 });
        });
    });
});
