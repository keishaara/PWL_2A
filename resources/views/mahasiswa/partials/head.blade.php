<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: {
                        navy: '#14213D',
                        coral: '#FF6B5B',
                        blue: '#1E90FF',
                        cyber: '#121E38',
                        warmBg: '#F8F6F1',
                        amber: '#FCCC6B',
                    }
                }
            }
        }
    }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    html {
        scroll-behavior: smooth;
    }
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #F8F6F1;
    }

    /* Pulse Ring Effect */
    @keyframes pulse-ring {
        0% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(30, 144, 255, 0.6); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(30, 144, 255, 0); }
        100% { transform: scale(0.96); box-shadow: 0 0 0 0 rgba(30, 144, 255, 0); }
    }
    .pulse-ring-badge {
        animation: pulse-ring 2.4s cubic-bezier(0.45, 0, 0.55, 1) infinite;
    }

    /* Skeleton Shimmer Effect */
    @keyframes shimmer {
        100% { transform: translateX(100%); }
    }
    .skeleton-shimmer {
        position: relative;
        overflow: hidden;
        background-color: #E2E8F0;
    }
    .skeleton-shimmer::after {
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        transform: translateX(-100%);
        background-image: linear-gradient(
            90deg,
            rgba(255, 255, 255, 0) 0,
            rgba(255, 255, 255, 0.4) 20%,
            rgba(255, 255, 255, 0.7) 60%,
            rgba(255, 255, 255, 0)
        );
        animation: shimmer 1.8s infinite;
        content: '';
    }

    /* Card Micro Hover Lift */
    .card-interactive {
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .card-interactive:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(20, 33, 61, 0.08);
    }
</style>