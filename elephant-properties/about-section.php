<div class="rts-about-area-one rts-section-gap">
    <div class="container pb--50 pb_sm--0">
        <div class="row">
            <div class="col-lg-5">
                <div class="thumbnail-about-one rts-reveal-one">
                    <img class="rts-reveal-image-one" src="assets/images/about/01.jpg" alt="about">
                </div>
            </div>

            <div class="col-lg-6 mt_md--50 mt_sm--50">
                <div class="about-style-one-right ep-content">

                    <!-- Animated elephant: background of the content, 0.1 opacity -->
                    <div class="ep-elephant-bg" aria-hidden="true">
                        <div class="ep-stage">
                            <div class="ep-eleph">
                                <img class="ep-body" src="assets/images/elephant/body.png" alt="">
                                <div class="ep-legw"><img src="assets/images/elephant/leg.png" alt=""></div>
                                <div class="ep-trunkw"><img class="ep-trunk" src="assets/images/elephant/trunk.png" alt=""></div>
                            </div>
                            <img class="ep-ground" src="assets/images/elephant/ground.png" alt="">
                        </div>
                    </div>

                    <div class="ep-text">
                        <div class="title-style-left">
                            <div class="pre-title-area">
                                <img src="assets/images/about/02.png" alt="about">
                                <span class="pre-title">About Us</span>
                            </div>
                            <h2 class="title mt--0 mb--25 quote">Creating Inspiring Spaces
                                Discover Premier Interior
                                Design Experts</h2>
                        </div>
                        <p class="disc mb--15">
                            At our interior design company, we are passionate about creating spaces that inspire
                            and enhance your lifestyle. With a team of skilled designers and professionals, we are
                            strive to provide exceptional interior design services that exceed your expectations.
                        </p>
                        <p class="disc">
                            We believe that a well-designed space can have a profound impact on your well-being and
                            quality of life. Whether it's your home, office, or any other interior environment is we
                            understand the importance of creating a space that reflects your personality with meets your
                            functional needs, and brings you joy.
                        </p>
                        <a href="#" class="rts-btn btn-border">Enquire Now</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .ep-content { position: relative; }
    .ep-text { position: relative; z-index: 2; }

    /* background elephant: sits behind the text, 0.1 opacity, never blocks clicks */
    .ep-elephant-bg {
        position: absolute;
        inset: 0;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.1;
        pointer-events: none;
        overflow: hidden;
    }
    .ep-stage {
        position: relative;
        width: min(100%, 440px);
        aspect-ratio: 304 / 289;
    }
    .ep-stage * { position: absolute; inset: 0; width: 100%; height: 100%; display: block; }
    .ep-stage img { object-fit: contain; user-select: none; }
</style>

<!-- If GSAP is already loaded on your site, remove this line -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script>
(function () {
    var root = document.querySelector(".ep-elephant-bg");
    if (!root || typeof gsap === "undefined") return;
    var q = function (s) { return root.querySelector(s); };

    // Pivots in % of the 304x289 logo: trunk base, top of the front leg, ground under the feet
    gsap.set([q(".ep-trunkw"), q(".ep-trunk")], { transformOrigin: "73% 30.5%" });
    gsap.set(q(".ep-legw"), { transformOrigin: "74.3% 58%" });
    gsap.set(q(".ep-eleph"), { transformOrigin: "50% 95.5%" });
    gsap.set(q(".ep-ground"), { transformOrigin: "50% 50%" });

    function idle() {
        // breathing + trunk sway loop forever
        gsap.to(q(".ep-eleph"), { scaleY: 1.012, scaleX: 0.998, duration: 2.2, yoyo: true, repeat: -1, ease: "sine.inOut" });
        gsap.fromTo(q(".ep-trunk"), { rotation: -2.5 }, { rotation: 4, duration: 2.6, yoyo: true, repeat: -1, ease: "sine.inOut" });

        // front leg lifts and stomps
        gsap.timeline({ repeat: -1, repeatDelay: 2.8, delay: 1 })
            .to(q(".ep-legw"), { rotation: -7, y: -3, duration: 0.45, ease: "power2.out" })
            .to(q(".ep-legw"), { rotation: 0, y: 0, duration: 0.7, ease: "bounce.out" });

        // trumpet moment
        gsap.timeline({ repeat: -1, repeatDelay: 5, delay: 3.5 })
            .to(q(".ep-trunkw"), { rotation: -3, scale: 1.035, duration: 0.35, ease: "power2.out" })
            .to(q(".ep-eleph"), { y: -5, duration: 0.35, ease: "power2.out" }, 0)
            .to(q(".ep-trunkw"), { rotation: 0, scale: 1, duration: 1.1, ease: "elastic.out(1,.4)" })
            .to(q(".ep-eleph"), { y: 0, duration: 0.8, ease: "bounce.out" }, 0.35);
    }

    function intro() {
        gsap.timeline()
            .from(q(".ep-ground"), { scaleX: 0, opacity: 0, duration: 0.8, ease: "power3.out" })
            .from(q(".ep-eleph"), { y: 46, opacity: 0, scaleY: 0.82, duration: 1.1, ease: "back.out(1.7)" }, 0.2)
            .from(q(".ep-trunkw"), { rotation: 24, duration: 1.8, ease: "elastic.out(1,.35)" }, 0.7)
            .to(q(".ep-legw"), { rotation: -7, y: -3, duration: 0.4, ease: "power2.out" }, 1.3)
            .to(q(".ep-legw"), { rotation: 0, y: 0, duration: 0.7, ease: "bounce.out" }, 1.7)
            .add(idle, 2.3);
    }

    // start when the About section scrolls into view
    if ("IntersectionObserver" in window) {
        var io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) { io.disconnect(); intro(); }
        }, { threshold: 0.25 });
        io.observe(root);
    } else {
        intro();
    }
})();
</script>
