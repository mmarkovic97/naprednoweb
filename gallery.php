<?php
    print '
		<h1>Gallery</h1>
        
        <style>
            /* Koristimo potpuno novu klasu kako stari style.css ne bi mogao pokvariti dizajn */
            .bmw-modern-gallery {
                display: grid !important;
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)) !important;
                gap: 30px !important;
                padding: 20px !important;
                max-width: 1200px !important;
                margin: 0 auto !important;
                font-family: Arial, sans-serif !important;
                width: 100% !important;
                box-sizing: border-box !important;
                clear: both !important; /* Poništava stare float elemente */
            }

            .bmw-modern-gallery figure {
                background: #ffffff !important;
                border: 1px solid #e1e1e1 !important;
                border-radius: 8px !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden !important;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05) !important;
                transition: transform 0.2s ease, box-shadow 0.2s ease !important;
                display: flex !important;
                flex-direction: column !important;
                width: 100% !important; /* Prisiljava karticu da popuni grid */
                max-width: none !important;
                float: none !important;
            }

            .bmw-modern-gallery figure:hover {
                transform: translateY(-5px) !important;
                box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1) !important;
            }

            .bmw-modern-gallery figure a {
                display: block !important;
                width: 100% !important;
                height: 220px !important;
                overflow: hidden !important;
                background: #f5f5f5 !important;
                cursor: zoom-in !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .bmw-modern-gallery figure img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                display: block !important;
                transition: transform 0.3s ease !important;
                margin: 0 !important;
                padding: 0 !important;
                float: none !important;
            }

            .bmw-modern-gallery figure:hover img {
                transform: scale(1.03) !important;
            }

            .bmw-modern-gallery figcaption {
                padding: 20px !important;
                font-size: 14px !important;
                color: #444444 !important;
                line-height: 1.6 !important;
                text-align: left !important;
                flex-grow: 1 !important;
                background: #ffffff !important;
                margin: 0 !important;
                width: auto !important;
            }

            /* ========================================= */
            /* STILOVI ZA LIGHTBOX (POVEĆANU SLIKU)      */
            /* ========================================= */
            #lightbox {
                display: none;
                position: fixed;
                z-index: 9999;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.85);
                align-items: center;
                justify-content: center;
                cursor: zoom-out;
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            #lightbox.active {
                display: flex;
                opacity: 1;
            }

            #lightbox img {
                max-width: 90vw;
                max-height: 90vh;
                border-radius: 8px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.5);
                transform: scale(0.8);
                transition: transform 0.3s ease;
            }

            #lightbox.active img {
                transform: scale(1);
            }
        </style>

        <div class="bmw-modern-gallery">
            <figure id="1">
                <a href="gallery/bmw_1.jpg">
                    <img src="gallery/bmw_1.jpg" alt="BMW 1 series" title="BMW 1 series">
                </a>
                <figcaption>The BMW 1 Series (F70) is the fourth generation of the BMW 1 Series range of subcompact executive hatchback cars. Like the previous generation F40 1 Series, the F70 1 Series uses a front-wheel drive configuration and is only available as a 5-door hatchback.</figcaption>
            </figure>
            
            <figure id="2">
                <a href="gallery/bmw_2.jpg">
                    <img src="gallery/bmw_2.jpg" alt="BMW 2 series" title="BMW 2 series">
                </a>
                <figcaption>The BMW 2 Series (G42) is the second generation of the BMW 2 Series subcompact executive coupé, the successor in 2021 to the F22 2 Series coupé and convertible.</figcaption>
            </figure>
            
            <figure id="3">
                <a href="gallery/bmw_3.jpg">
                    <img src="gallery/bmw_3.jpg" alt="BMW 3 series" title="BMW 3 series">
                </a>
                <figcaption>The seventh generation of the BMW 3 Series range consists of the BMW G20 (sedan version) and BMW G21 (wagon version, marketed as Touring) compact executive cars. The G20/G21 has been in production since mid-October 2018 with a facelift in July 2022 and is often collectively referred to as the G20.</figcaption>
            </figure>
            
            <figure id="4">
                <a href="gallery/bmw_4.jpg">
                    <img src="gallery/bmw_4.jpg" alt="BMW 4 series" title="BMW 4 series">
                </a>
                <figcaption>The second generation of the BMW 4 Series consists of the BMW G22 (coupé version) along with the BMW G23 (convertible version) and BMW G26 (5-door liftback version, marketed as the Gran Coupé) compact executive cars.</figcaption>
            </figure>
            
            <figure id="5">
                <a href="gallery/bmw_5.jpg">
                    <img src="gallery/bmw_5.jpg" alt="BMW 5 series" title="BMW 5 series">
                </a>
                <figcaption>The BMW 5 Series (G60) is an executive car manufactured and marketed by German luxury automaker BMW since 2023. The lineup consists of the G60 saloon, G61 estate (marketed as Touring), and the G68 long-wheelbase sedan. It represents the eighth generation of the BMW 5 Series, succeeding the G30 model and the G32 6 Series liftback.</figcaption>
            </figure>
            
            <figure id="6">
                <a href="gallery/bmw_7.jpg">
                    <img src="gallery/bmw_7.jpg" alt="BMW 7 series" title="BMW 7 series">
                </a>
                <figcaption>G70 is the internal designation for the seventh generation of the BMW 7 Series, a range of luxury cars produced by the German luxury vehicle manufacturer BMW since July 2022.</figcaption>
            </figure>
            
            <figure id="7">
                <a href="gallery/bmw_8.jpg">
                    <img src="gallery/bmw_8.jpg" alt="BMW 8 series" title="BMW 8 series">
                </a>
                <figcaption>The second-generation of the BMW 8 Series consists of the BMW G14 (convertible version), BMW G15 (two-door coupe version) grand tourers and BMW G16 (four-door "Gran Coupe" sedan version) executive cars (E). The G14/G15/G16 generation has been in production since 2018, and is often collectively referred to as the G15.</figcaption>
            </figure>
            
            <figure id="8">
                <a href="gallery/bmw_x5.jpg">
                    <img src="gallery/bmw_x5.jpg" alt="BMW X5" title="BMW X5">
                </a>
                <figcaption>The G05 BMW X5 is a mid-size luxury crossover SUV produced by German automaker BMW. It is the fourth and current generation of the BMW X5. It was launched in 2018 as the successor to the F15 X5.</figcaption>
            </figure>
            
            <figure id="9">
                <a href="gallery/bmw_x6.jpg">
                    <img src="gallery/bmw_x6.jpg" alt="BMW X6" title="BMW X6">
                </a>
                <figcaption>The BMW X6 is a mid-size luxury crossover SUV by German automaker BMW. The BMW X6 is the originator of the sports activity coupé (SAC), referencing its sloping rear roof design.</figcaption>
            </figure>
            
            <figure id="10">
                <a href="gallery/bmw_x7.jpg">
                    <img src="gallery/bmw_x7.jpg" alt="BMW X7" title="BMW X7">
                </a>
                <figcaption>The BMW X7 is a full-size luxury crossover sport utility vehicle manufactured by BMW. It is BMWs largest and 2nd most expensive SUV in its line-up.</figcaption>
            </figure>
        </div>
        
        <div id="lightbox">
            <img src="" alt="Enlarged gallery image">
        </div>

        <script>
            const lightbox = document.getElementById("lightbox");
            const lightboxImg = lightbox.querySelector("img");
            // Ažuriran JavaScript kako bi pratio novu klasu kontejnera
            const links = document.querySelectorAll(".bmw-modern-gallery figure a");

            links.forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault(); 
                    lightboxImg.src = this.href; 
                    lightbox.classList.add("active"); 
                });
            });

            lightbox.addEventListener("click", function() {
                this.classList.remove("active");
            });
        </script>
        ';
?>