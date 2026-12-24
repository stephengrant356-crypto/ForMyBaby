(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const snowCanvas = document.getElementById('snowfall');
    const context = snowCanvas && snowCanvas.getContext('2d');

    if (snowCanvas && context && !reducedMotion) {
        let flakes = [];
        let width = 0;
        let height = 0;

        const resizeSnow = () => {
            const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
            width = window.innerWidth;
            height = window.innerHeight;
            snowCanvas.width = width * pixelRatio;
            snowCanvas.height = height * pixelRatio;
            context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
            flakes = Array.from({ length: Math.min(75, Math.ceil(width / 18)) }, () => ({
                x: Math.random() * width,
                y: Math.random() * height,
                radius: Math.random() * 1.8 + 0.6,
                speed: Math.random() * 0.45 + 0.2,
                drift: Math.random() * 0.35 - 0.175,
                opacity: Math.random() * 0.42 + 0.18,
            }));
        };

        const drawSnow = () => {
            context.clearRect(0, 0, width, height);
            flakes.forEach((flake) => {
                context.beginPath();
                context.arc(flake.x, flake.y, flake.radius, 0, Math.PI * 2);
                context.fillStyle = `rgba(255, 250, 239, ${flake.opacity})`;
                context.fill();
                flake.y += flake.speed;
                flake.x += flake.drift;
                if (flake.y > height + 4) {
                    flake.y = -4;
                    flake.x = Math.random() * width;
                }
                if (flake.x < -4) flake.x = width + 4;
                if (flake.x > width + 4) flake.x = -4;
            });
            window.requestAnimationFrame(drawSnow);
        };

        resizeSnow();
        window.addEventListener('resize', resizeSnow, { passive: true });
        drawSnow();
    }

    const pageTransition = document.getElementById('page-transition');
    if (pageTransition) {
        const curtain = pageTransition.querySelector('#page-transition-curtain');
        const wipe = pageTransition.querySelector('#page-transition-wipe');
        const starFade = pageTransition.querySelector('#page-transition-star-fade');
        const starSpin = pageTransition.querySelector('#page-transition-star-spin');
        const animations = [wipe, starFade, starSpin];
        let navigationPending = false;

        const playPageWipe = (fromX, toX, arriving, onComplete) => {
            if (animations.some((animation) => !animation || typeof animation.beginElement !== 'function')) {
                onComplete();
                return;
            }

            pageTransition.hidden = false;
            document.body.classList.add('page-transitioning');
            curtain.setAttribute('x', fromX);
            wipe.setAttribute('from', fromX);
            wipe.setAttribute('to', toX);
            starFade.setAttribute('from', arriving ? '1' : '0');
            starFade.setAttribute('to', arriving ? '0' : '1');
            starSpin.setAttribute('from', arriving ? '180 50 50' : '0 50 50');
            starSpin.setAttribute('to', arriving ? '360 50 50' : '180 50 50');
            wipe.addEventListener('endEvent', () => {
                if (arriving) {
                    pageTransition.hidden = true;
                    document.body.classList.remove('page-transitioning');
                }
                onComplete();
            }, { once: true });
            wipe.beginElement();
            starFade.beginElement();
            starSpin.beginElement();
        };

        const currentUrl = new URL(window.location.href);
        const arrivalDirection = currentUrl.searchParams.get('page-transition');
        if (arrivalDirection === 'next' || arrivalDirection === 'previous') {
            currentUrl.searchParams.delete('page-transition');
            window.history.replaceState(window.history.state, '', `${currentUrl.pathname}${currentUrl.search}${currentUrl.hash}`);
            if (reducedMotion) {
                pageTransition.hidden = true;
            } else {
                const exitX = arrivalDirection === 'next' ? '100' : '-100';
                playPageWipe('0', exitX, true, () => {});
            }
        }

        document.addEventListener('click', (event) => {
            const link = event.target instanceof Element ? event.target.closest('a[data-page-transition]') : null;
            if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

            event.preventDefault();
            if (navigationPending) return;
            navigationPending = true;

            const direction = link.dataset.transitionDirection === 'previous' ? 'previous' : 'next';
            const destination = new URL(link.href);
            destination.searchParams.set('page-transition', direction);
            const navigate = () => window.location.assign(destination.href);
            if (reducedMotion) {
                navigate();
                return;
            }

            const startX = direction === 'next' ? '-100' : '100';
            playPageWipe(startX, '0', false, navigate);
        });
    }

    const viewer = document.getElementById('photo-viewer');
    if (viewer) {
        const cards = Array.from(document.querySelectorAll('.photo-card'));
        const image = viewer.querySelector('.viewer-image');
        const heartRain = viewer.querySelector('.viewer-heart-rain');
        let activePhotoIndex = 0;
        let returnFocus = null;
        const createMemorySparkle = (card) => {
            if (reducedMotion) return;
            ['♡', '✦', '♥', '✧'].forEach((symbol, index) => {
                const sparkle = document.createElement('span');
                sparkle.className = 'memory-sparkle';
                sparkle.textContent = symbol;
                sparkle.setAttribute('aria-hidden', 'true');
                sparkle.style.setProperty('--sparkle-x', `${(index - 1.5) * 24}px`);
                sparkle.style.setProperty('--sparkle-delay', `${index * 45}ms`);
                card.appendChild(sparkle);
                sparkle.addEventListener('animationend', () => sparkle.remove(), { once: true });
            });
        };

        const rainHearts = () => {
            if (!heartRain || reducedMotion) return;
            heartRain.replaceChildren();
            ['♡', '♥', '♡', '♥', '♡', '♥', '♡', '♥', '♡', '♥', '♡', '♥'].forEach((symbol) => {
                const heart = document.createElement('span');
                heart.className = 'falling-heart';
                heart.textContent = symbol;
                heart.style.setProperty('--heart-left', `${Math.random() * 94 + 3}%`);
                heart.style.setProperty('--heart-delay', `${Math.random() * 0.45}s`);
                heart.style.setProperty('--heart-duration', `${1.7 + Math.random() * 0.8}s`);
                heart.style.setProperty('--heart-drift', `${Math.round(Math.random() * 90 - 45)}px`);
                heartRain.appendChild(heart);
                heart.addEventListener('animationend', () => heart.remove(), { once: true });
            });
        };

        const showPhoto = (index) => {
            activePhotoIndex = (index + cards.length) % cards.length;
            const card = cards[activePhotoIndex];
            image.src = card.dataset.photoSrc;
            image.alt = card.dataset.photoCaption;
            rainHearts();
        };

        cards.forEach((card, index) => {
            if (!reducedMotion) {
                let tiltFrame = 0;
                const resetTilt = () => {
                    if (tiltFrame) window.cancelAnimationFrame(tiltFrame);
                    tiltFrame = 0;
                    card.style.removeProperty('--photo-hover-x');
                    card.style.removeProperty('--photo-hover-y');
                };

                card.addEventListener('pointermove', (event) => {
                    if (event.pointerType === 'touch' || tiltFrame) return;
                    tiltFrame = window.requestAnimationFrame(() => {
                        tiltFrame = 0;
                        const bounds = card.getBoundingClientRect();
                        if (!bounds.width || !bounds.height) return;
                        const x = (event.clientX - bounds.left) / bounds.width;
                        const y = (event.clientY - bounds.top) / bounds.height;
                        card.style.setProperty('--photo-hover-x', `${((0.5 - y) * 12).toFixed(2)}deg`);
                        card.style.setProperty('--photo-hover-y', `${((x - 0.5) * 12).toFixed(2)}deg`);
                    });
                });
                card.addEventListener('pointerleave', resetTilt);
            }

            card.addEventListener('click', () => {
                if (!cards.length) return;
                returnFocus = card;
                createMemorySparkle(card);
                showPhoto(index);
                viewer.showModal();
            });
        });

        viewer.querySelector('.viewer-close').addEventListener('click', () => viewer.close());
        viewer.querySelector('.viewer-previous').addEventListener('click', () => showPhoto(activePhotoIndex - 1));
        viewer.querySelector('.viewer-next').addEventListener('click', () => showPhoto(activePhotoIndex + 1));
        viewer.addEventListener('click', (event) => {
            if (event.target === viewer) viewer.close();
        });
        viewer.addEventListener('close', () => {
            if (returnFocus) returnFocus.focus();
        });
        viewer.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') showPhoto(activePhotoIndex - 1);
            if (event.key === 'ArrowRight') showPhoto(activePhotoIndex + 1);
        });
    }

    const openLetter = document.getElementById('open-letter');
    const envelope = document.getElementById('envelope');
    const letterReveal = document.getElementById('letter-reveal');
    const letterCopy = document.getElementById('letter-copy');
    const letterSource = document.getElementById('letter-source');
    const letterNext = document.getElementById('letter-next');

    if (openLetter && envelope && letterReveal && letterCopy && letterSource && letterNext) {
        let letterStarted = false;
        let letterTypewriterTimeout = null;
        const startLetterTyping = () => {
            letterTypewriterTimeout = null;
            if (letterStarted) return;
            letterStarted = true;
            const text = letterSource.textContent.trim();
            if (reducedMotion) {
                letterCopy.textContent = text;
                return;
            }
            let character = 0;
            const typeNext = () => {
                letterCopy.textContent = text.slice(0, character);
                character += 1;
                if (character <= text.length) window.setTimeout(typeNext, 24);
            };
            typeNext();
        };

        openLetter.addEventListener('click', () => {
            const isOpen = envelope.classList.toggle('is-open');
            openLetter.setAttribute('aria-expanded', String(isOpen));
            openLetter.innerHTML = isOpen
                ? 'Close my letter <span aria-hidden="true">♡</span>'
                : 'Open my letter <span aria-hidden="true">♡</span>';
            letterReveal.hidden = !isOpen;
            letterNext.hidden = !isOpen;
            if (isOpen && !letterStarted) {
                if (reducedMotion) {
                    startLetterTyping();
                } else {
                    letterTypewriterTimeout = window.setTimeout(startLetterTyping, 2000);
                }
            } else if (!isOpen && letterTypewriterTimeout !== null) {
                window.clearTimeout(letterTypewriterTimeout);
                letterTypewriterTimeout = null;
            }
        });

    }

})();
