<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIMISHI | Todo para tu michi</title>
    <style>
        :root {
            --orange: #ff8a00;
            --orange-dark: #e26900;
            --yellow: #ffc34d;
            --cream: #fff7f0;
            --cream-dark: #fff0df;
            --brown: #3c2417;
            --white: #ffffff;
            --shadow: 0 8px 24px rgba(60, 36, 23, 0.08);
            --transition: all 0.35s ease;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: var(--brown); background: var(--cream); line-height: 1.5; }
        a { text-decoration: none; color: inherit; }

        /* BOTONES Y PILLS */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            background: var(--brown); color: var(--white); border: none;
            padding: 13px 24px; border-radius: 12px; font-weight: 700; font-size: 15px;
            cursor: pointer; transition: var(--transition);
        }
        .btn:hover { transform: translateY(-2px); opacity: 0.92; }
        .btn-orange { background: var(--orange); }
        .btn-orange:hover { background: var(--orange-dark); }

        .pill {
            display: inline-block; background: var(--cream-dark); color: var(--brown);
            border-radius: 50px; padding: 10px 18px; margin: 6px 6px 6px 0;
            font-weight: 700; font-size: 14px; transition: var(--transition);
        }
        .pill:hover { background: var(--yellow); }

        /* CABECERA Y BARRA FLOTANTE */
        .top-header {
            background: var(--white); padding: 16px 4%;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px; flex-wrap: wrap; position: relative; z-index: 90;
            box-shadow: 0 2px 12px rgba(60, 36, 23, 0.05);
        }
        .logo {
            display: inline-flex;
            align-items: center;
            color: var(--orange);
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -0.5px;
        }
        .logo img {
            height: 48px;
            width: auto;
            display: block;
            object-fit: contain;
        }
        .navlinks { display: flex; gap: 22px; align-items: center; flex-wrap: wrap; font-weight: 600; }
        .navlinks a:hover { color: var(--orange); }

        .floating-navbar {
            position: fixed; top: 18px; left: 50%; transform: translate(-50%, -140%);
            opacity: 0; pointer-events: none; z-index: 1002;
            background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 138, 0, 0.25); box-shadow: 0 12px 32px rgba(60, 36, 23, 0.16);
            border-radius: 50px; padding: 10px 26px; display: flex; align-items: center; gap: 8px;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease;
        }
        .floating-navbar.visible { transform: translate(-50%, 0); opacity: 1; pointer-events: auto; }
        .floating-logo { color: var(--orange); font-weight: 900; font-size: 18px; margin-right: 10px; padding-right: 14px; border-right: 2px solid var(--cream-dark); }
        .floating-navbar a.nav-item,
        .floating-navbar button.nav-item {
            background: transparent; border: none; font-family: inherit; color: var(--brown);
            padding: 8px 16px; border-radius: 50px; font-weight: 700; font-size: 14px;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
            transition: var(--transition);
        }
        .floating-navbar a.nav-item:hover,
        .floating-navbar button.nav-item:hover,
        .floating-navbar button.nav-item.active { background: var(--orange); color: var(--white); }

        .nav-chevron {
            font-size: 10px;
            transition: transform 0.25s ease;
        }
        .floating-navbar button.nav-item.active .nav-chevron {
            transform: rotate(180deg);
        }

        /* MEGA MENÚ DESPLEGABLE DE PRODUCTOS */
        .mega-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(25, 18, 12, 0.52);
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        .mega-backdrop.open {
            opacity: 1;
            pointer-events: auto;
        }

        .mega-dropdown {
            position: fixed;
            top: 82px;
            left: 50%;
            transform: translate(-50%, -14px);
            width: min(1240px, 95vw);
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(34, 20, 10, 0.24);
            border: 1px solid rgba(255, 138, 0, 0.2);
            padding: 34px 40px;
            z-index: 1001;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.28s ease, transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
            text-align: left;
        }
        .mega-dropdown.open {
            opacity: 1;
            pointer-events: auto;
            transform: translate(-50%, 0);
        }

        .mega-grid {
            display: grid;
            grid-template-columns: 1.45fr 1fr 1.35fr;
            gap: 34px;
            align-items: start;
        }

        .mega-heading {
            font-size: 15px;
            font-weight: 800;
            color: var(--brown);
            margin-bottom: 16px;
        }

        .mega-cat-cols {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 24px;
        }

        .mega-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .mega-list a {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: #4f463f;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .mega-list a:hover {
            color: var(--orange-dark);
            transform: translateX(4px);
        }

        .paw-bullet {
            color: var(--orange);
            font-size: 14px;
            line-height: 1.35;
            flex-shrink: 0;
        }

        .mega-banners {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .mega-promo-card {
            position: relative;
            border-radius: 14px;
            padding: 20px 22px;
            min-height: 118px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .mega-promo-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(60, 36, 23, 0.14);
        }

        .mega-promo-card.orange-card {
            background: linear-gradient(120deg, #ff7b00 0%, #ffaa2b 100%);
            color: var(--white);
        }

        .mega-promo-card.cream-card {
            background: linear-gradient(120deg, #ffe9cc 0%, #ffd299 100%);
            color: var(--brown);
        }

        .mega-promo-text h5 {
            font-size: 15px;
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .mega-promo-pill {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 12px;
            border-radius: 50px;
            background: var(--brown);
            color: var(--white);
        }

        .mega-promo-badge {
            background: var(--orange);
            color: var(--white);
            font-weight: 900;
            font-size: 13px;
            line-height: 1.1;
            text-align: center;
            padding: 11px 10px;
            border-radius: 50%;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .mega-promo-emoji {
            font-size: 46px;
            line-height: 1;
            flex-shrink: 0;
            filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.14));
        }

        .carrito-link {
            display: inline-flex; align-items: center; gap: 8px; background: var(--cream-dark);
            padding: 10px 16px; border-radius: 12px; font-weight: 700; transition: var(--transition);
        }
        .carrito-link:hover { background: var(--orange); color: var(--white); }

        /* HERO SLIDER */
        .hero-slider { position: relative; overflow: hidden; width: 100%; }
        .slides-track { display: flex; transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1); width: 100%; }
        .slide {
            min-width: 100%; padding: 65px 8%; display: grid; grid-template-columns: 1.2fr 1fr;
            align-items: center; gap: 30px; min-height: 460px; background: linear-gradient(120deg, #ff8a00, #ffbe45);
        }
        .slide.slide-banner { display: block; padding: 0; min-height: unset; }
        .slide.slide-banner a, .slide.slide-banner img { display: block; width: 100%; height: auto; }
        .slide:nth-child(2) { background: linear-gradient(120deg, #ff9914, #ffd166); }
        .slide:nth-child(3) { background: linear-gradient(120deg, #f77f00, #fcbf49); }
        .slide:nth-child(4) { background: linear-gradient(120deg, #ff8500, #ffb703); }
        .slide:nth-child(5) { background: linear-gradient(120deg, #fb8500, #ffd670); }

        .slide-content strong { display: inline-block; background: rgba(255, 255, 255, 0.35); padding: 6px 14px; border-radius: 50px; font-size: 14px; }
        .slide-content h2 { font-size: clamp(34px, 4.8vw, 62px); line-height: 1.08; margin: 16px 0; font-weight: 900; }
        .slide-content p { font-size: 19px; margin-bottom: 26px; max-width: 520px; }
        .hero-art { display: flex; justify-content: center; align-items: center; position: relative; min-height: 270px; }
        .cat-emoji { font-size: clamp(140px, 20vw, 230px); filter: drop-shadow(0 15px 8px rgba(93, 49, 0, 0.2)); user-select: none; }
        .sale-badge {
            position: absolute; right: 8%; top: 5px; background: var(--white); color: var(--orange-dark);
            padding: 22px 16px; border-radius: 50%; font-weight: 900; font-size: 20px; transform: rotate(12deg); box-shadow: var(--shadow);
        }
        .slider-arrow {
            position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255, 255, 255, 0.85);
            color: var(--brown); border: none; width: 46px; height: 46px; border-radius: 50%; font-size: 20px; font-weight: bold;
            cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); transition: var(--transition);
        }
        .slider-arrow:hover { background: var(--brown); color: var(--white); }
        .slider-arrow.prev { left: 18px; }
        .slider-arrow.next { right: 18px; }
        .slider-dots { position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); display: flex; gap: 10px; z-index: 10; }
        .dot { width: 12px; height: 12px; border-radius: 50%; border: none; background: rgba(60, 36, 23, 0.3); cursor: pointer; transition: var(--transition); }
        .dot.active { width: 30px; border-radius: 10px; background: var(--brown); }

        /* CARRUSEL DE MARCAS */
        .brands-section { background: var(--white); padding: 38px 4% 44px; border-bottom: 1px solid rgba(60, 36, 23, 0.06); overflow: hidden; text-align: center; }
        .brands-title { font-size: 18px; font-weight: 700; margin-bottom: 24px; }
        .brands-marquee {
            width: 100%; max-width: 1340px; margin: 0 auto; overflow: hidden;
            -webkit-mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
            mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
        }
        .brands-track { display: flex; width: max-content; gap: 22px; padding: 8px 0; animation: scrollBrands 26s linear infinite; }
        .brands-marquee:hover .brands-track { animation-play-state: paused; }
        .brand-card {
            width: 135px; height: 105px; background: var(--white); border: 1px solid rgba(60, 36, 23, 0.08);
            border-radius: 16px; box-shadow: 0 4px 14px rgba(60, 36, 23, 0.04);
            display: flex; align-items: center; justify-content: center; padding: 16px; flex-shrink: 0; transition: var(--transition); cursor: pointer;
        }
        .brand-card:hover { transform: translateY(-4px); border-color: var(--orange); box-shadow: 0 10px 22px rgba(255, 138, 0, 0.16); }
        .brand-card img { max-width: 100%; max-height: 100%; object-fit: contain; filter: grayscale(20%); transition: var(--transition); }
        .brand-card:hover img { filter: grayscale(0%); transform: scale(1.06); }
        .brand-fallback { font-weight: 800; font-size: 14px; opacity: 0.85; line-height: 1.2; }
        @keyframes scrollBrands { to { transform: translateX(-25%); } }

        /* SECCIONES Y CATEGORÍAS */
        section { width: 100%; padding: 55px 3.5%; text-align: left; }
        section h2 { font-size: 30px; margin-bottom: 8px; }
        .categories-title { font-size: 26px; font-weight: 900; letter-spacing: 0.4px; text-transform: uppercase; margin-bottom: 26px; }

        .categories-grid { display: grid; grid-template-columns: repeat(5, minmax(200px, 240px)); justify-content: start; gap: 20px; }
        .category-card {
            background: #f1ede8; border-radius: 12px; padding: 34px 18px 26px; min-height: 255px;
            display: flex; flex-direction: column; align-items: center; justify-content: space-between; text-align: center;
            transition: background-color 0.3s ease;
        }
        .category-card:hover { background: #eae3db; }
        .category-media { width: 135px; height: 130px; display: flex; align-items: center; justify-content: center; margin-bottom: 18px; }
        .category-media img, .category-media .category-fallback-icon {
            max-width: 100%; max-height: 100%; object-fit: contain;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1); will-change: transform;
        }
        .category-fallback-icon { font-size: 62px; line-height: 1; user-select: none; }
        .category-card:hover .category-media img,
        .category-card:hover .category-media .category-fallback-icon { transform: scale(1.16); }
        .category-name { font-size: 13.5px; font-weight: 800; letter-spacing: 0.4px; text-transform: uppercase; line-height: 1.35; }

        /* BLOGS INFORMATIVOS (PALETA CÁLIDA MIMISHI) */
        .blogs-showcase {
            width: 100%;
            background: var(--cream-dark);
            color: var(--brown);
            padding: 75px 1.2%;
            border-top: 2px solid rgba(60, 36, 23, 0.08);
            border-bottom: 2px solid rgba(60, 36, 23, 0.08);
        }
        .blogs-header { margin-bottom: 34px; padding: 0 0.5%; }
        .blogs-header h2 { font-size: 28px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.6px; color: var(--brown); margin-bottom: 4px; }
        .blogs-header p { color: var(--brown); opacity: 0.8; font-size: 15px; }
        .blogs-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 16px; }
        .blog-card {
            background: linear-gradient(180deg, var(--white) 0%, #fffaf4 100%);
            border: 1.5px solid rgba(60, 36, 23, 0.1); border-radius: 14px; overflow: hidden; height: 760px;
            display: flex; flex-direction: column; justify-content: space-between; text-align: center;
            box-shadow: var(--shadow);
            transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
        }
        .blog-card:hover {
            border-color: var(--orange);
            box-shadow: 0 18px 36px rgba(255, 138, 0, 0.18);
            transform: translateY(-4px);
        }
        .blog-text { position: relative; z-index: 2; padding: 52px 24px 20px; }
        .blog-text h3 { font-size: 21px; font-weight: 900; line-height: 1.25; text-transform: uppercase; letter-spacing: 0.5px; color: var(--brown); margin-bottom: 10px; }
        .blog-text p { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--orange-dark); }
        .blog-media { width: 100%; height: 540px; display: flex; align-items: flex-end; justify-content: center; overflow: hidden; }
        .blog-media img { width: 100%; height: 100%; object-fit: cover; object-position: center bottom; transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1); }
        .blog-card:hover .blog-media img { transform: scale(1.06); }
        .blog-fallback {
            width: 100%; height: 100%; background: radial-gradient(circle at 50% 68%, rgba(255, 195, 77, 0.32), transparent 72%);
            display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 18px; padding: 20px 20px 65px;
            transition: transform 0.4s ease;
        }
        .blog-card:hover .blog-fallback { transform: scale(1.07); }
        .blog-fallback-emoji { font-size: 130px; filter: drop-shadow(0 14px 18px rgba(60, 36, 23, 0.16)); }
        .blog-fallback-tag {
            font-size: 12px; font-weight: 800; color: var(--brown); background: var(--cream-dark);
            border: 1px solid rgba(255, 138, 0, 0.35); padding: 6px 16px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.6px;
        }

        /* SECCIÓN COVERFLOW ESCALONADO: PRODUCTOS MÁS COMPRADOS POR CATEGORÍA */
        .featured-coverflow-section {
            position: relative;
            width: 100%;
            background-color: var(--white);
            background-image: radial-gradient(#d5dce4 1.3px, transparent 1.3px);
            background-size: 20px 20px;
            padding: 72px 0 80px;
            text-align: center;
            overflow: hidden;
        }

        .featured-coverflow-header {
            margin-bottom: 42px;
            padding: 0 20px;
        }

        .featured-coverflow-title {
            position: relative;
            display: inline-block;
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #161d2f;
            z-index: 1;
        }

        .featured-coverflow-title::after {
            content: '';
            position: absolute;
            left: -4px;
            right: -4px;
            bottom: 2px;
            height: 11px;
            background: rgba(255, 138, 0, 0.26);
            transform: rotate(-1.2deg);
            z-index: -1;
            border-radius: 3px;
        }

        .coverflow-stage {
            position: relative;
            width: 100%;
            max-width: 1480px;
            height: 500px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
        }

        .cf-card {
            position: absolute;
            width: 340px;
            height: 470px;
            border-radius: 14px;
            overflow: hidden;
            background: var(--cream-dark);
            box-shadow: 0 18px 42px rgba(22, 29, 47, 0.22);
            cursor: pointer;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.45s ease,
                        filter 0.45s ease,
                        box-shadow 0.45s ease;
            will-change: transform;
        }

        .cf-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            pointer-events: none;
        }

        .cf-card-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: linear-gradient(155deg, #fff5e9 0%, #ffe0bd 100%);
        }

        .cf-card-emoji {
            font-size: 135px;
            filter: drop-shadow(0 16px 20px rgba(60, 36, 23, 0.18));
            margin-bottom: 14px;
        }

        .cf-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(22, 16, 12, 0.84) 0%, rgba(22, 16, 12, 0.22) 45%, transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
            text-align: left;
            color: var(--white);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .cf-card.is-center .cf-card-overlay {
            opacity: 1;
        }

        .cf-cat-badge {
            align-self: flex-start;
            background: var(--orange);
            color: var(--white);
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 6px 14px;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.22);
        }

        .cf-card-info h3 {
            font-size: 20px;
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 6px;
        }

        .cf-card-info p {
            font-size: 13.5px;
            opacity: 0.92;
            margin-bottom: 14px;
        }

        .cf-card-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .cf-price {
            font-size: 21px;
            font-weight: 900;
            color: var(--yellow);
        }

        .cf-cta {
            background: var(--white);
            color: var(--brown);
            font-size: 12.5px;
            font-weight: 800;
            padding: 9px 16px;
            border-radius: 50px;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .cf-cta:hover {
            background: var(--orange);
            color: var(--white);
        }

        .cf-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 30;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid rgba(60, 36, 23, 0.12);
            background: rgba(255, 255, 255, 0.94);
            color: var(--brown);
            font-size: 20px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.14);
            transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
        }

        .cf-nav-btn:hover {
            background: var(--orange);
            color: var(--white);
            transform: translateY(-50%) scale(1.08);
        }

        .cf-nav-btn.prev { left: 3%; }
        .cf-nav-btn.next { right: 3%; }

        .cf-category-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 32px;
            padding: 0 20px;
        }

        .cf-tab {
            background: var(--cream-dark);
            color: var(--brown);
            border: 1.5px solid transparent;
            border-radius: 50px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: var(--transition);
        }

        .cf-tab:hover {
            border-color: var(--orange);
        }

        .cf-tab.active {
            background: var(--orange);
            color: var(--white);
            box-shadow: 0 6px 16px rgba(255, 138, 0, 0.28);
        }

        /* NUEVO FOOTER E-COMMERCE MIMISHI */
        .site-footer {
            display: grid;
            grid-template-columns: 1fr 380px;
            background: #ff7b00;
            color: var(--white);
            text-align: left;
        }

        .footer-main {
            padding: 60px 4.5% 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 48px;
        }

        .footer-columns {
            display: grid;
            grid-template-columns: repeat(4, minmax(150px, 1fr));
            gap: 28px;
        }

        .footer-col h4 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 16px;
            color: var(--white);
        }

        .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-col a {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.92);
            transition: opacity 0.25s ease, transform 0.25s ease;
            display: inline-block;
        }

        .footer-col a:hover {
            color: var(--white);
            opacity: 1;
            transform: translateX(3px);
            text-decoration: underline;
        }

        .footer-trust {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 28px;
            padding-top: 10px;
        }

        .footer-trust-block h5 {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--white);
            color: #1f1f1f;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.18);
        }

        .payment-badges {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pay-badge {
            background: var(--white);
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .pay-yape { color: #742284; }
        .pay-plin { color: #00b2a9; }
        .pay-mp { color: #009ee3; }
        .pay-izipay { color: #ff4240; }
        .pay-card { color: #1a1f71; }

        .reclamaciones-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.78);
            border-radius: 10px;
            padding: 12px 20px;
            color: var(--white);
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.25;
            transition: background 0.25s ease, transform 0.25s ease;
            margin-top: 8px;
        }

        .reclamaciones-btn:hover {
            background: rgba(255, 255, 255, 0.14);
            transform: translateY(-2px);
        }

        .footer-copyright {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
            padding-top: 8px;
        }

        /* BLOQUE LATERAL DERECHO DE SUSCRIPCIÓN */
        .footer-newsletter {
            position: relative;
            background: #ff9429;
            padding: 60px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
        }

        .footer-newsletter::before {
            content: '';
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            bottom: -70px;
            right: -60px;
            pointer-events: none;
        }

        .newsletter-content {
            position: relative;
            z-index: 1;
        }

        .newsletter-content h3 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .newsletter-content p {
            font-size: 14px;
            line-height: 1.45;
            margin-bottom: 22px;
            color: rgba(255, 255, 255, 0.95);
        }

        .newsletter-form {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
        }

        .newsletter-input {
            width: 100%;
            padding: 13px 16px;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.28);
            color: var(--white);
            font-size: 14px;
            outline: none;
        }

        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.88);
        }

        .newsletter-input:focus {
            background: rgba(255, 255, 255, 0.38);
        }

        .newsletter-btn {
            background: var(--white);
            color: #ff7b00;
            border: none;
            border-radius: 8px;
            padding: 11px 24px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .newsletter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.14);
        }

        /* RESPONSIVE */
        @media (max-width: 1280px) {
            .categories-grid, .blogs-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .blog-card { height: 490px; }
        }
        @media (max-width: 1060px) {
            .site-footer { grid-template-columns: 1fr; }
            .footer-columns { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cf-card { width: 290px; height: 420px; }
            .coverflow-stage { height: 450px; }
            .mega-grid { grid-template-columns: 1fr 1fr; }
            .mega-banners { grid-column: 1 / -1; flex-direction: row; }
            .mega-promo-card { flex: 1; }
        }
        @media (max-width: 900px) {
            .slide { grid-template-columns: 1fr; text-align: center; padding: 50px 10%; }
            .slide.slide-banner { padding: 0; height: 360px; }
            .slide-content p { margin-inline: auto; }
            .categories-grid, .blogs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 650px) {
            .floating-navbar { width: 94%; padding: 8px 12px; justify-content: center; flex-wrap: wrap; border-radius: 20px; }
            .floating-logo { display: none; }
            .floating-navbar a.nav-item,
            .floating-navbar button.nav-item { padding: 6px 10px; font-size: 13px; }
            .cf-card { width: 255px; height: 380px; }
            .coverflow-stage { height: 400px; }
            .mega-dropdown { top: 76px; padding: 22px; max-height: 78vh; overflow-y: auto; }
            .mega-grid { grid-template-columns: 1fr; gap: 22px; }
            .mega-banners { flex-direction: column; }
        }
        @media (max-width: 540px) {
            .categories-grid, .blogs-grid, .footer-columns { grid-template-columns: 1fr; }
            .blog-card { height: 440px; }
            .top-header, .navlinks { justify-content: center; }
            .slide.slide-banner { height: 260px; }
            .slider-arrow { width: 38px; height: 38px; font-size: 16px; }
            .brand-card { width: 115px; height: 88px; padding: 12px; }
        }
    </style>
</head>

<body>
    <!-- CABECERA -->
    <header class="top-header">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/LogoMimishi.png') }}" alt="MIMISHI">
        </a>
        <div class="navlinks">
            @guest
                <a href="{{ route('login.form') }}">Ingresar</a>
                <a href="{{ route('registro.form') }}" class="btn btn-orange">Crear cuenta</a>
            @endguest
            @auth
                <a href="{{ route('carrito.index') }}" class="carrito-link">🛒 Mi carrito</a>
                @if(auth()->user()->hasPermission('productos.gestionar'))
                    <a href="{{ route('admin.productos.index') }}">Administración</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-orange" type="submit">Salir</button>
                </form>
            @endauth
        </div>
    </header>

    <!-- BARRA FLOTANTE -->
    <nav class="floating-navbar" id="floatingNavbar" aria-label="Navegación rápida">
        <a href="{{ route('home') }}" class="floating-logo">🐾</a>
        <a href="{{ route('home') }}" class="nav-item">Inicio</a>
        <a href="#blogs" class="nav-item">Blogs</a>
        <button type="button" class="nav-item" id="productosMenuBtn" aria-expanded="false" aria-controls="productosMegaMenu">
            Productos <span class="nav-chevron">&#9662;</span>
        </button>
        <a href="{{ route('nosotros') }}" class="nav-item">Nosotros</a>
        <a href="{{ route('contacto') }}" class="nav-item">Contacto</a>
    </nav>

    <!-- FONDO OSCURECIDO Y MEGA MENÚ DE PRODUCTOS -->
    <div class="mega-backdrop" id="megaBackdrop"></div>
    <div class="mega-dropdown" id="productosMegaMenu" role="region" aria-label="Catálogo por categoría">
        <div class="mega-grid">
            <!-- Columna 1: Por categoría (6 categorías actuales de MIMISHI) -->
            <div>
                <h4 class="mega-heading">Por categoría</h4>
                <div class="mega-cat-cols">
                    <ul class="mega-list">
                        <li><a href="#categorias" class="mega-link"><span class="paw-bullet">🐾</span><span>Alimentos</span></a></li>
                        <li><a href="#categorias" class="mega-link"><span class="paw-bullet">🐾</span><span>Arena y areneros</span></a></li>
                        <li><a href="#categorias" class="mega-link"><span class="paw-bullet">🐾</span><span>Antipulgas y salud</span></a></li>
                    </ul>
                    <ul class="mega-list">
                        <li><a href="#categorias" class="mega-link"><span class="paw-bullet">🐾</span><span>Rascadores y juguetes</span></a></li>
                        <li><a href="#categorias" class="mega-link"><span class="paw-bullet">🐾</span><span>Camas y transportadores</span></a></li>
                        <li><a href="#categorias" class="mega-link"><span class="paw-bullet">🐾</span><span>Accesorios e higiene</span></a></li>
                    </ul>
                </div>
            </div>

            <!-- Columna 2: Los más buscados (vacío por ahora para alimentarse dinámicamente de las búsquedas) -->
            <div>
                <h4 class="mega-heading">Los más buscados</h4>
                <ul class="mega-list" id="losMasBuscadosList">
                    @if(isset($masBuscados) && count($masBuscados) > 0)
                        @foreach($masBuscados as $busqueda)
                            <li>
                                <a href="#productos" class="mega-link">
                                    <span class="paw-bullet">🐾</span>
                                    <span>{{ $busqueda }}</span>
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>

            <!-- Columna 3: Banners promocionales -->
            <div class="mega-banners">
                <a href="#productos" class="mega-promo-card orange-card">
                    <div class="mega-promo-text">
                        <h5>¡Engríe a tu michi<br>como se merece!</h5>
                        <span class="mega-promo-pill">Venta exclusiva</span>
                    </div>
                    <span class="mega-promo-emoji">🐈</span>
                </a>
                <a href="#categorias" class="mega-promo-card cream-card">
                    <div class="mega-promo-text">
                        <span style="font-size:12px; font-weight:700; display:block;">Lo mejor en</span>
                        <h5 style="font-size:18px; margin:2px 0 0;">ACCESORIOS</h5>
                    </div>
                    <span class="mega-promo-badge">12%<br>DSCTO</span>
                </a>
            </div>
        </div>
    </div>

    <!-- HERO SLIDER -->
    <div class="hero-slider" id="heroSlider">
        <div class="slides-track" id="slidesTrack">
            <div class="slide slide-banner">
                <a href="#productos"><img src="{{ asset('images/Promocional1.png') }}" alt="Bienvenidos a Mimishi Pet Shop"></a>
            </div>
            @foreach([
                ['Diversión asegurada', 'Juguetes interactivos y rascadores', 'Mantén activo a tu felino y protege tus muebles con nuestros rascadores resistentes.', '#productos', 'VER JUGUETES', '🧶', 'NUEVO'],
                ['Descanso premium', 'Camas suaves y cuevas acogedoras', 'El rincón perfecto para las 16 horas diarias de siesta que tu gato merece.', '#productos', 'EXPLORAR CAMAS', '🛌', 'TOP VENTAS'],
                ['Estilo y seguridad', 'Collares, placas y arneses', 'Diseños cómodos y seguros para que tu michi luzca increíble en casa o de paseo.', '#categorias', 'VER CATEGORÍAS', '🎀', '2x1'],
                ['Alimentación saludable', 'Comederos ergonómicos y snacks', 'Cuida su postura y premia su buen comportamiento con lo mejor de MIMISHI.', '#productos', 'DESCUBRIR MÁS', '🐟', 'ENVÍO RÁPIDO']
            ] as [$tag, $titulo, $desc, $link, $btnText, $emoji, $badge])
                <div class="slide">
                    <div class="slide-content">
                        <strong>{{ $tag }}</strong>
                        <h2>{{ $titulo }}</h2>
                        <p>{{ $desc }}</p>
                        <a class="btn" href="{{ $link }}">{{ $btnText }}</a>
                    </div>
                    <div class="hero-art">
                        <div class="cat-emoji">{{ $emoji }}</div>
                        <div class="sale-badge">{{ $badge }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <button class="slider-arrow prev" id="prevSlide" aria-label="Anterior">&#10094;</button>
        <button class="slider-arrow next" id="nextSlide" aria-label="Siguiente">&#10095;</button>
        <div class="slider-dots" id="sliderDots">
            @for($i = 0; $i < 5; $i++)
                <button class="dot {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}" aria-label="Diapositiva {{ $i + 1 }}"></button>
            @endfor
        </div>
    </div>

    <!-- MARCAS EN MOVIMIENTO -->
    <div class="brands-section">
        <p class="brands-title">Las mejores marcas, en un solo lugar</p>
        @php
            $marcas = [
                ['equilibrio.png', 'EQUILÍBRIO'],
                ['taste-of-the-wild.png', 'Taste of the Wild'],
                ['nd.png', 'N&D PRIME'],
                ['petkit.png', 'PETKIT'],
                ['leonardo.png', 'LEONARDO'],
                ['tiki-cat.png', 'Tiki Cat'],
                ['applaws.png', 'Applaws'],
                ['monge.png', 'Monge'],
            ];
        @endphp
        <div class="brands-marquee">
            <div class="brands-track">
                @for($loopGroup = 0; $loopGroup < 4; $loopGroup++)
                    @foreach($marcas as [$img, $nombre])
                        <div class="brand-card" {!! $loopGroup > 0 ? 'aria-hidden="true"' : '' !!}>
                            <img src="{{ asset('images/marcas/' . $img) }}" alt="{{ $loopGroup === 0 ? $nombre : '' }}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <span class="brand-fallback" style="display:none;">{{ $nombre }}</span>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>

    <!-- DESCUBRIR POR CATEGORÍA -->
    <section id="categorias">
        <h2 class="categories-title">DESCUBRIR POR CATEGORÍA</h2>
        <div class="categories-grid">
            @foreach([
                ['alimentos.png', '🥫', 'ALIMENTOS'],
                ['arenas-areneros.png', '📦', 'ARENAS Y ARENEROS'],
                ['antipulgas-salud.png', '💊', 'ANTIPULGAS Y SALUD'],
                ['rascadores-juguetes.png', '🧶', 'RASCADORES Y JUGUETES'],
                ['camas-transportadores.png', '🛏️', 'CAMAS Y TRANSPORTADORES'],
                ['accesorios-higiene.png', '🎀', 'ACCESORIOS E HIGIENE'],
            ] as [$img, $emoji, $nombre])
                <a href="#productos" class="category-card">
                    <div class="category-media">
                        <img src="{{ asset('images/categorias/' . $img) }}" alt="{{ $nombre }}"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <span class="category-fallback-icon" style="display:none;">{{ $emoji }}</span>
                    </div>
                    <span class="category-name">{{ $nombre }}</span>
                </a>
            @endforeach
        </div>

        @if(isset($categorias) && $categorias->isNotEmpty())
            <div style="margin-top: 22px;">
                @foreach($categorias as $categoria)
                    <span class="pill">{{ $categoria->nombre }}</span>
                @endforeach
            </div>
        @endif
    </section>

    <!-- GUÍA Y BLOG FELINO -->
    <div class="blogs-showcase" id="blogs">
        <div class="blogs-header">
            <h2>GUÍA Y BLOG FELINO MIMISHI</h2>
            <p>Consejos prácticos de nutrición, salud y comportamiento para consentir a tu gato.</p>
        </div>

        <div class="blogs-grid">
            @foreach([
                ['ALIMENTACIÓN SEGÚN SU EDAD', 'CACHORROS, ADULTOS Y SENIORS', 'blog1.png', '🥣', 'Nutrición Felina'],
                ['CÓMO ELEGIR LA ARENA IDEAL', 'AGLOMERANTE, SÍLICE Y SIN OLORES', 'blog2.png', '🧼', 'Higiene en Casa'],
                ['JUEGOS QUE REDUCEN EL ESTRÉS', 'INSTINTO CAZADOR ACTIVO', 'blog3.png', '🐈', 'Comportamiento'],
                ['PREVENCIÓN CONTRA PULGAS', 'PROTECCIÓN TODO EL AÑO', 'blog4.png', '🩺', 'Salud y Cuidado'],
                ['VIAJES TRANQUILOS EN TRANSPORTADOR', 'ADAPTACIÓN SIN MIEDO', 'blog5.png', '🧳', 'Paseos Seguros'],
            ] as [$titulo, $subtitulo, $img, $emoji, $tag])
                <a href="#productos" class="blog-card">
                    <div class="blog-text">
                        <h3>{{ $titulo }}</h3>
                        <p>{{ $subtitulo }}</p>
                    </div>
                    <div class="blog-media">
                        <img src="{{ asset('images/blogs/' . $img) }}" alt="{{ $titulo }}"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="blog-fallback" style="display:none;">
                            <span class="blog-fallback-emoji">{{ $emoji }}</span>
                            <span class="blog-fallback-tag">{{ $tag }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- PRODUCTOS MÁS COMPRADOS POR CATEGORÍA (ESTILO COVERFLOW ESCALONADO) -->
    <section class="featured-coverflow-section" id="productos">
        <div class="featured-coverflow-header">
            <h2 class="featured-coverflow-title">PRODUCTOS MÁS COMPRADOS</h2>
        </div>

        @php
            $masComprados = [
                [
                    'categoria' => 'Alimentos',
                    'producto'  => 'N&D Prime Pollo y Granada 1.5kg',
                    'desc'      => 'Nutrición natural libre de granos para gatos adultos.',
                    'precio'    => 'S/ 89.90',
                    'imagen'    => 'top-alimentos.jpg',
                    'emoji'     => '🥫',
                ],
                [
                    'categoria' => 'Arena y Areneros',
                    'producto'  => 'Arena Bentonita Ultra Aglomerante 10kg',
                    'desc'      => 'Control total de olores y cero polvo en casa.',
                    'precio'    => 'S/ 45.00',
                    'imagen'    => 'top-arenas.jpg',
                    'emoji'     => '📦',
                ],
                [
                    'categoria' => 'Antipulgas y Salud',
                    'producto'  => 'Pipeta Antipulgas Protección Total',
                    'desc'      => 'Elimina pulgas y ácaros durante 30 días continuos.',
                    'precio'    => 'S/ 48.00',
                    'imagen'    => 'top-antipulgas.jpg',
                    'emoji'     => '💊',
                ],
                [
                    'categoria' => 'Rascadores y Juguetes',
                    'producto'  => 'Torre Rascador de Madera + Cueva',
                    'desc'      => 'Postes de sisal natural y plataformas de descanso.',
                    'precio'    => 'S/ 189.00',
                    'imagen'    => 'top-rascadores.jpg',
                    'emoji'     => '🧶',
                ],
                [
                    'categoria' => 'Camas y Transportadores',
                    'producto'  => 'Cama Cueva Felpa Suave + Mochila',
                    'desc'      => 'Máximo confort para siestas y salidas seguras.',
                    'precio'    => 'S/ 119.00',
                    'imagen'    => 'top-camas.jpg',
                    'emoji'     => '🛏️',
                ],
                [
                    'categoria' => 'Accesorios e Higiene',
                    'producto'  => 'Fuente Bebedero Automática PETKIT',
                    'desc'      => 'Agua filtrada y en movimiento las 24 horas.',
                    'precio'    => 'S/ 159.00',
                    'imagen'    => 'top-accesorios.jpg',
                    'emoji'     => '🎀',
                ],
            ];
        @endphp

        <div class="coverflow-stage" id="coverflowStage">
            <button type="button" class="cf-nav-btn prev" id="cfPrev" aria-label="Anterior">&#10094;</button>

            @foreach($masComprados as $idx => $item)
                <article class="cf-card" data-index="{{ $idx }}">
                    <img src="{{ asset('images/mas-comprados/' . $item['imagen']) }}" alt="{{ $item['producto'] }}"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="cf-card-fallback" style="display:none;">
                        <span class="cf-card-emoji">{{ $item['emoji'] }}</span>
                    </div>

                    <div class="cf-card-overlay">
                        <span class="cf-cat-badge">{{ $item['categoria'] }}</span>
                        <div class="cf-card-info">
                            <h3>{{ $item['producto'] }}</h3>
                            <p>{{ $item['desc'] }}</p>
                            <div class="cf-card-bottom">
                                <span class="cf-price">{{ $item['precio'] }}</span>
                                <a href="#categorias" class="cf-cta">Ver categoría</a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach

            <button type="button" class="cf-nav-btn next" id="cfNext" aria-label="Siguiente">&#10095;</button>
        </div>

        <div class="cf-category-tabs" id="cfTabs">
            @foreach($masComprados as $idx => $item)
                <button type="button" class="cf-tab {{ $idx === 3 ? 'active' : '' }}" data-index="{{ $idx }}">
                    {{ $item['categoria'] }}
                </button>
            @endforeach
        </div>
    </section>

    <!-- FOOTER E-COMMERCE MIMISHI -->
    <footer class="site-footer">
        <div class="footer-main">
            <!-- 1. Columnas principales -->
            <div class="footer-columns">
                <!-- Columna 1: MIMISHI / Nosotros -->
                <div class="footer-col">
                    <h4>MIMISHI</h4>
                    <ul>
                        <li><a href="{{ route('nosotros') }}">Quiénes somos</a></li>
                        <li><a href="{{ route('contacto') }}">Contáctanos</a></li>
                        <li><a href="#preguntas-frecuentes">Preguntas frecuentes (FAQ)</a></li>
                        <li><a href="#blogs">Blog gatuno / Consejos</a></li>
                    </ul>
                </div>

                <!-- Columna 2: Mi cuenta -->
                <div class="footer-col">
                    <h4>Mi cuenta</h4>
                    <ul>
                        <li><a href="{{ auth()->check() ? route('home') : route('login.form') }}">Mis datos</a></li>
                        <li><a href="{{ auth()->check() ? route('carrito.index') : route('login.form') }}">Mis pedidos</a></li>
                        <li><a href="{{ auth()->check() ? route('home') : route('login.form') }}">Mis direcciones</a></li>
                        <li><a href="{{ auth()->check() ? route('home') : route('login.form') }}">Cambiar contraseña</a></li>
                    </ul>
                </div>

                <!-- Columna 3: Categorías -->
                <div class="footer-col">
                    <h4>Categorías</h4>
                    <ul>
                        @foreach([
                            'Alimentos',
                            'Arena y areneros',
                            'Antipulgas y salud',
                            'Rascadores y juguetes',
                            'Camas y transportadores',
                            'Accesorios e higiene',
                            'Ofertas / Combos',
                            'Lo nuevo'
                        ] as $catFooter)
                            <li><a href="#productos">{{ $catFooter }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Columna 4: Legales -->
                <div class="footer-col">
                    <h4>Legales</h4>
                    <ul>
                        <li><a href="#politica-envio">Política de envío</a></li>
                        <li><a href="#politica-devoluciones">Política de cambios y devoluciones</a></li>
                        <li><a href="#politica-privacidad">Política de privacidad</a></li>
                        <li><a href="#terminos-condiciones">Términos y condiciones</a></li>
                        <li><a href="#terminos-promociones">T&amp;C de Promociones / Cuotas</a></li>
                    </ul>
                </div>
            </div>

            <!-- 3. Parte inferior: Confianza y contacto -->
            <div class="footer-trust">
                <div class="footer-trust-block">
                    <h5>Síguenos</h5>
                    <div class="social-links">
                        <a href="https://facebook.com" target="_blank" rel="noopener" class="social-btn" aria-label="Facebook">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="https://tiktok.com" target="_blank" rel="noopener" class="social-btn" aria-label="TikTok">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                        </a>
                    </div>
                </div>

                <div class="footer-trust-block">
                    <h5>Métodos de pago</h5>
                    <div class="payment-badges">
                        <span class="pay-badge pay-yape">Yape</span>
                        <span class="pay-badge pay-plin">Plin</span>
                        <span class="pay-badge pay-mp">Mercado Pago</span>
                        <span class="pay-badge pay-izipay">izipay</span>
                        <span class="pay-badge pay-card">VISA / MC</span>
                    </div>
                </div>

                <div class="footer-trust-block">
                    <a href="#libro-reclamaciones" class="reclamaciones-btn">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                        <span>Libro de<br>Reclamaciones</span>
                    </a>
                </div>
            </div>

            <!-- Copyright -->
            <p class="footer-copyright">© 2026 MIMISHI. Todos los derechos reservados.</p>
        </div>

        <!-- 2. Bloque lateral derecho: Suscripción / Newsletter -->
        <div class="footer-newsletter">
            <div class="newsletter-content">
                <h3>¡Únete al club michi!</h3>
                <p>Déjanos tu email y recibe ofertas exclusivas, tips y un descuento en tu primera compra.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('¡Gracias por unirte al club michi de MIMISHI! 🐾'); this.reset();">
                    <input type="email" class="newsletter-input" placeholder="Tu correo electrónico" required>
                    <button type="submit" class="newsletter-btn">Suscribirme</button>
                </form>
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const floatingNav = document.getElementById('floatingNavbar');
            const prodBtn = document.getElementById('productosMenuBtn');
            const megaMenu = document.getElementById('productosMegaMenu');
            const megaBackdrop = document.getElementById('megaBackdrop');

            const toggleMegaMenu = (forceState) => {
                const isOpen = typeof forceState === 'boolean'
                    ? forceState
                    : !megaMenu.classList.contains('open');
                megaMenu.classList.toggle('open', isOpen);
                megaBackdrop.classList.toggle('open', isOpen);
                prodBtn.classList.toggle('active', isOpen);
                prodBtn.setAttribute('aria-expanded', String(isOpen));
            };

            prodBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleMegaMenu();
            });

            megaBackdrop.addEventListener('click', () => toggleMegaMenu(false));
            megaMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => toggleMegaMenu(false));
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') toggleMegaMenu(false);
            });

            window.addEventListener('scroll', () => {
                const isVisible = window.scrollY > 140;
                floatingNav.classList.toggle('visible', isVisible);
                if (!isVisible) toggleMegaMenu(false);
            }, { passive: true });

            const track = document.getElementById('slidesTrack');
            const dots = [...document.querySelectorAll('.dot')];
            const total = track.children.length;
            let idx = 0, timer;

            const goTo = (n) => {
                idx = (n + total) % total;
                track.style.transform = `translateX(-${idx * 100}%)`;
                dots.forEach((d, i) => d.classList.toggle('active', i === idx));
            };

            const play = () => { clearInterval(timer); timer = setInterval(() => goTo(idx + 1), 5000); };

            document.getElementById('nextSlide').onclick = () => { goTo(idx + 1); play(); };
            document.getElementById('prevSlide').onclick = () => { goTo(idx - 1); play(); };
            dots.forEach(d => d.onclick = () => { goTo(+d.dataset.index); play(); });

            const slider = document.getElementById('heroSlider');
            slider.onmouseenter = () => clearInterval(timer);
            slider.onmouseleave = play;
            play();

            /* COVERFLOW ESCALONADO DE PRODUCTOS MÁS COMPRADOS */
            const cfCards = [...document.querySelectorAll('.cf-card')];
            const cfTabs = [...document.querySelectorAll('.cf-tab')];
            const totalCf = cfCards.length;
            let cfActive = 3;

            const renderCoverflow = () => {
                const isMobile = window.innerWidth <= 650;
                const stepX = isMobile ? 120 : 215;

                cfCards.forEach((card, i) => {
                    let offset = i - cfActive;
                    if (offset > totalCf / 2) offset -= totalCf;
                    if (offset < -totalCf / 2) offset += totalCf;

                    const abs = Math.abs(offset);
                    const scale = Math.max(0.62, 1 - abs * 0.115);
                    const translateX = offset * stepX;
                    const zIndex = 20 - abs;

                    card.classList.toggle('is-center', offset === 0);
                    card.style.zIndex = zIndex;
                    card.style.transform = `translateX(${translateX}px) scale(${scale})`;
                    card.style.opacity = abs > 3 ? '0' : (offset === 0 ? '1' : String(Math.max(0.55, 1 - abs * 0.13)));
                    card.style.filter = offset === 0 ? 'none' : `brightness(${Math.max(0.84, 1 - abs * 0.05)})`;
                });

                cfTabs.forEach((t, i) => t.classList.toggle('active', i === cfActive));
            };

            const setCfActive = (n) => {
                cfActive = (n + totalCf) % totalCf;
                renderCoverflow();
            };

            cfCards.forEach((card, i) => {
                card.onclick = () => { if (i !== cfActive) setCfActive(i); };
            });
            cfTabs.forEach((tab, i) => {
                tab.onclick = () => setCfActive(i);
            });
            document.getElementById('cfNext').onclick = () => setCfActive(cfActive + 1);
            document.getElementById('cfPrev').onclick = () => setCfActive(cfActive - 1);
            window.addEventListener('resize', renderCoverflow);
            renderCoverflow();
        });
    </script>
</body>
</html>
