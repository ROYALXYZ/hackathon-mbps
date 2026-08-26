<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';

interface Particle {
    x: number;
    y: number;
    vx: number;
    vy: number;
    size: number;
}

interface ClickMark {
    x: number;
    y: number;
    size: number;
    alpha: number;
    life: number;
}

const PARTICLE_COUNT = 100;
const CLICK_RADIUS = 100;

const canvasRef = ref<HTMLCanvasElement | null>(null);

onMounted(() => {
    const canvas = canvasRef.value;
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let particles: Particle[] = [];
    let marks: ClickMark[] = [];
    let animationFrameId = 0;

    const init = (): void => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        particles = Array.from({ length: PARTICLE_COUNT }, () => ({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            vx: (Math.random() - 0.5) * 4,
            vy: (Math.random() - 0.5) * 4,
            size: Math.random() * 2 + 1,
        }));
    };

    const drawMarks = (): void => {
        for (let i = marks.length - 1; i >= 0; i--) {
            const mark = marks[i];
            ctx.beginPath();
            ctx.arc(mark.x, mark.y, mark.size, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(0, 255, 255, ${mark.alpha})`;
            ctx.fill();

            mark.life -= 0.01;
            mark.alpha = Math.max(0, mark.life);
            mark.size += 0.2;

            if (mark.life <= 0) {
                marks.splice(i, 1);
            }
        }
    };

    const drawParticles = (): void => {
        ctx.fillStyle = 'rgba(255, 255, 255, 0.4)';
        particles.forEach((particle) => {
            ctx.beginPath();
            ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
            ctx.fill();

            particle.x += particle.vx;
            particle.y += particle.vy;

            if (particle.x < 0 || particle.x > canvas.width) particle.vx *= -1;
            if (particle.y < 0 || particle.y > canvas.height) particle.vy *= -1;
        });
    };

    const draw = (): void => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        drawMarks();
        drawParticles();
        animationFrameId = requestAnimationFrame(draw);
    };

    const handleClick = (event: MouseEvent): void => {
        const rect = canvas.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;

        marks.push({ x, y, size: 5, alpha: 1, life: 1 });

        particles.forEach((particle) => {
            const dx = particle.x - x;
            const dy = particle.y - y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            if (distance < CLICK_RADIUS) {
                particle.vx += (dx / distance) * 5;
                particle.vy += (dy / distance) * 5;
            }
        });
    };

    init();
    draw();

    window.addEventListener('resize', init);
    canvas.addEventListener('click', handleClick);

    onBeforeUnmount(() => {
        window.removeEventListener('resize', init);
        canvas.removeEventListener('click', handleClick);
        cancelAnimationFrame(animationFrameId);
    });
});
</script>

<template>
    <canvas
        ref="canvasRef"
        class="absolute inset-0 z-0 h-full w-full cursor-crosshair opacity-60 mix-blend-screen"
    />
</template>
