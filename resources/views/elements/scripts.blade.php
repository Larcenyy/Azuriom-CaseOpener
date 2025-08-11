@push('footer-scripts')
    <script>
        let isOpening = false; // Flag

        function showAlert(message) {
            const existing = document.getElementById('open-alert');
            if (existing) existing.remove();

            const alert = document.createElement('div');
            alert.className = 'alert alert-warning mt-3';
            alert.id = 'open-alert';
            alert.role = 'alert';
            alert.textContent = message;

            const container = document.getElementById('unbox-area');
            container.insertBefore(alert, container.firstChild);

            setTimeout(() => {
                alert.remove();
            }, 3000); //
        }

        // const items = [
        //     { rarity: 'blue', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'purple', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'pink', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'red', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'yellow', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'yellow', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'yellow', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'yellow', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' },
        //     { rarity: 'yellow', image: '{{ plugin_asset('mydailychest', 'img/coin.svg') }}' }
        // ];

        const items = {!! json_encode($items) !!};

        function getColor(rarity) {
            const colors = {
                blue: '#007bff',
                purple: '#6f42c1',
                pink: '#e83e8c',
                red: '#dc3545',
                yellow: '#ffc107'
            };
            return colors[rarity] || '#ccc'; // default color
        }

        function random(min, max) {
            return Math.floor(Math.random() * (max - min) + min);
        }

        function createCard(rand, index) {
            let rarity = 'blue';
            if (rand < 0.5) rarity = 'yellow';
            else if (rand < 2) rarity = 'red';
            else if (rand < 5) rarity = 'pink';
            else if (rand < 20) rarity = 'purple';

            const availableRarities = items.map(i => i.rent);
            if (!availableRarities.includes(rarity)) {
                rarity = items[random(0, items.length)].rent;
            }

            const item = items.find(i => i.rent === rarity);

            const div = document.createElement('div');
            div.className = 'card-custom';
            div.dataset.rarity = rarity;
            div.id = 'itemNumber' + index;
            div.style.setProperty('background-color', getColor(rarity), 'important');
            div.dataset.name = item.name;

            const img = document.createElement('img');
            img.src = item && item.image ? item.image : '{{ plugin_asset('case-opener', 'img/coin.svg') }}';
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'contain';

            div.appendChild(img);
            // console.log(`Carte #${index} - Rareté: ${rarity} - Couleur: ${getColor(rarity)}`);

            return div;
        }


        function reset() {
            const cardList = document.getElementById('cardList');
            cardList.innerHTML = '';
            for (let i = 0; i < 210; i++) {
                const rand = random(1, 10000) / 100;
                const card = createCard(rand, i);
                cardList.appendChild(card);
            }
            cardList.firstElementChild.style.marginLeft = '-1000px';
        }

        function animateMarginLeft(element, to, duration, callback) {
            const start = performance.now();
            const from = parseInt(element.style.marginLeft) || 0;
            const distance = to - from;

            function animate(time) {
                const elapsed = time - start;
                const progress = Math.min(elapsed / duration, 1);
                const ease = easeOutCubic(progress);
                element.style.marginLeft = `${from + distance * ease}px`;

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else if (callback) {
                    callback();
                }
            }

            requestAnimationFrame(animate);
        }

        function easeOutCubic(t) {
            return (--t) * t * t + 1;
        }

        function openCase() {
            if (isOpening) {
                showAlert("{{ trans('case-opener::messages.wait_at') }}");
                return;
            }

            playerPaySpin()

            isOpening = true;
            const audio = new Audio('{{ plugin_asset('case-opener', 'sounds/open.mp3') }}');
            audio.play().catch(e => console.log("Error :", e));

            reset();

            const rand = random(1000, 20000);
            const childNumber = Math.floor(rand / 100) + 4;
            const firstCard = document.querySelector('.card-custom');
            const targetCard = document.getElementById('itemNumber' + childNumber);
            const reward = targetCard.dataset.name;
            const src = targetCard.querySelector('img').src;

            animateMarginLeft(firstCard, -rand, 6500, () => {
                targetCard.style.background = "linear-gradient(#00bf09, #246b27)";

                const rewardRarity = targetCard.dataset.rarity;
                const rewardImage = targetCard.querySelector('img').src;

                const itemName = targetCard.dataset.name;
                const wonItem = items.find(item => item.name === itemName);
                const name = wonItem?.name || "Object";
                const description = wonItem?.description ||
                    `{{ trans('case-opener::messages.rarety') }} : ${rewardRarity}`;
                const image = wonItem?.image || rewardImage;

                playerGetWin(wonItem)
            })
        }

        function displayAvailableItems() {
            const listContainer = document.querySelector('.listWin');
            listContainer.innerHTML = ''; // Reset

            items.forEach(item => {
                const div = document.createElement('div');
                div.className = 'preview-card text-center p-2';
                div.style.width = '100px';
                div.style.border = `3px solid ${getColor(item.rent)}`;
                div.style.borderRadius = '10px';

                const img = document.createElement('img');

                img.src = item.image ? item.image : '{{ plugin_asset('case-opener', 'img/coin.svg') }}';
                img.style.width = '100%';
                img.style.height = '60px';
                img.style.objectFit = 'contain';

                div.appendChild(img);
                listContainer.appendChild(div);
            });
        }


        document.addEventListener('DOMContentLoaded', displayAvailableItems);


        function playerPaySpin() {
            const spin = {{ $price_spin }};
            return axios.post('case-opener/spin', {
                    spin: spin,
                    item: 0,
                    price: 0,
                })
                .then(function(response) {
                    // console.log(response);
                })
                .catch(function(error) {
                    console.error('Error : ', error);
                    return null;
                });
        }

        function playerGetWin(wonItem) {
            // console.log(wonItem)

            return axios.post('case-opener/getwin', {
                    data: wonItem,
                })

                .then(function(response) {
                    const content = `
                <h5 class="text-success mb-3">🎉 {{ trans('case-opener::messages.you_win') }} : <strong>${wonItem.name}</strong></h5>
                    <img src="${wonItem?.image || '{{ plugin_asset('case-opener', 'img/coin.svg') }}'}" class="img-fluid mb-3" style="max-height: 120px;" />

                `;
                    document.getElementById('modal-body-content').innerHTML = content;

                    const modal = new bootstrap.Modal(document.getElementById('rewardModal'));
                    modal.show();

                    document.getElementById('rewardModal').addEventListener('hidden.bs.modal', () => {
                        isOpening = false;
                        location.reload(); // refresh
                    }, {
                        once: true
                    });
                })
                .catch(function(error) {
                    return null;
                });
        }
    </script>
@endpush
