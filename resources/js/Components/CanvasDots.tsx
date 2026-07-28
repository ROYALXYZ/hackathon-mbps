import { useEffect, useRef } from "react";

export default function CanvasDots() {
    const canvasRef = useRef<HTMLCanvasElement>(null);

    useEffect(() => {
        const canvas = canvasRef.current;
        if (!canvas) return;
        const ctx = canvas.getContext("2d");
        if (!ctx) return;

        let animationFrameId: number;
        let particles: { x: number; y: number; vx: number; vy: number; size: number }[] = [];
        let marks: { x: number; y: number; size: number; alpha: number; life: number }[] = [];

        const init = () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            particles = [];
            for (let i = 0; i < 100; i++) {
                particles.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    vx: (Math.random() - 0.5) * 4,
                    vy: (Math.random() - 0.5) * 4,
                    size: Math.random() * 2 + 1,
                });
            }
        };

        const draw = () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Draw marks (trails left by clicks)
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

            // Draw particles
            ctx.fillStyle = "rgba(255, 255, 255, 0.4)";
            particles.forEach(p => {
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                ctx.fill();

                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
            });

            animationFrameId = requestAnimationFrame(draw);
        };

        const handleClick = (e: MouseEvent) => {
            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            // Create a burst mark at click location
            marks.push({ x, y, size: 5, alpha: 1, life: 1 });
            
            // Push nearby particles away
            particles.forEach(p => {
                const dx = p.x - x;
                const dy = p.y - y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 100) {
                    p.vx += (dx / dist) * 5;
                    p.vy += (dy / dist) * 5;
                }
            });
        };

        init();
        draw();

        window.addEventListener("resize", init);
        canvas.addEventListener("click", handleClick);

        return () => {
            window.removeEventListener("resize", init);
            canvas.removeEventListener("click", handleClick);
            cancelAnimationFrame(animationFrameId);
        };
    }, []);

    return (
        <canvas
            ref={canvasRef}
            className="absolute inset-0 z-0 h-full w-full opacity-60 mix-blend-screen cursor-crosshair"
        />
    );
}
