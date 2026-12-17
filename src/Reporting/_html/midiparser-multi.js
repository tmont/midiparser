(function() {

	const stats = window.midiParserStats;
	const isMultiFile = stats.isMultiFile;
	let currentPage = 0;
    const numPages = stats.numPages;
	const pageHistory = [];

	var init = function() {
		document.getElementById('track-selector').addEventListener('change', (e) => {
			const trackNum = e.target.value;
			const trackOffset = stats.trackStats[trackNum].offset;
			console.log(`track ${trackNum} offset: ${trackOffset}`);

			if (!isMultiFile) {
				scrollTo(`track-${trackNum}`);
				return;
			}

			let newPage = null;
			const pageStats = stats.pageStats;
			for (let i = 0; i < pageStats.length; i++) {
				const offsetEnd = pageStats[i].offsetEnd || Infinity;
				if (trackOffset < offsetEnd) {
					newPage = i;
					break;
				}
			}

			if (typeof newPage !== 'number') {
				newPage = pageStats.length - 1;
			}

			newPage++;
			currentPage = newPage;
			gotoPage(Number(newPage), `track-${trackNum}`);
		});

		if (isMultiFile) {
			document.addEventListener('keyup', (e) => {
				switch (e.key) {
					case 'ArrowLeft':
						previousPage();
						break;
					case 'ArrowRight':
						nextPage();
						break;
				}
			});
		}

		const messageCenter = document.querySelector('.message-center');
		messageCenter.addEventListener('transitionend', (e) => {
			if (e.propertyName !== 'opacity') {
				return;
			}

			messageCenter.textContent = '';
			messageCenter.classList.remove('hiding');
		})

		nextPage();

        const dateFormatter = new Intl.DateTimeFormat([], {
            dateStyle: 'long',
            timeStyle: 'short',
        });
        document.querySelectorAll('time').forEach((time) => {
            const utc = time.getAttribute('datetime');
            if (!utc) {
                return;
            }

            time.innerText = dateFormatter.format(new Date(utc));
            time.setAttribute('title', utc);
        });

		const numberFormatter = new Intl.NumberFormat();
		document.querySelectorAll('.number-fmt').forEach((el) => {
			const num = Number(el.textContent);
			if (isNaN(num)) {
				return;
			}

			el.textContent = numberFormatter.format(num);
		});

		const eventDialog = document.getElementById('event-details');
		const eventToggler = document.querySelector('.event-details-toggler');
		const rect = eventToggler.getBoundingClientRect();
		eventDialog.style.left = rect.left + 'px';
		eventDialog.style.top = (rect.top + rect.height + 5) + 'px';

		const firstBtn = document.querySelector('.pagination-ctrl-first');
		const lastBtn = document.querySelector('.pagination-ctrl-last');
		const prevBtn = document.querySelector('.pagination-ctrl-prev');
		const nextBtn = document.querySelector('.pagination-ctrl-next');
		if (prevBtn) {
			firstBtn.disabled = true;
			firstBtn.addEventListener('click', () => {
				currentPage = 1;
				gotoPage(currentPage);
			});
			lastBtn.addEventListener('click', () => {
				currentPage = numPages;
				gotoPage(currentPage);
			});
			prevBtn.disabled = true;
			prevBtn.addEventListener('click', previousPage);
			nextBtn.addEventListener('click', nextPage);
		}
	};

	const updatePagination = () => {
		const totalPages = stats.numPages;
		const firstPage = Math.max(1, currentPage - 3);
		const lastPage = Math.min(totalPages, currentPage + 3);

		const container = document.querySelector('.pagination-ctrl-page-list');
		if (!container) {
			return;
		}
		container.innerHTML = '';

		for (let i = firstPage; i <= lastPage; i++) {
			const li = document.createElement('li');
			if (i === currentPage) {
				li.classList.add('active');
				li.textContent = i;
			} else {
				const btn = document.createElement('button');
				btn.classList.add('link');
				btn.textContent = i.toString();
				li.appendChild(btn);
				btn.addEventListener('click', () => {
					currentPage = i;
					gotoPage(currentPage);
				});
			}

			container.appendChild(li);
		}

		document.querySelector('.pagination-ctrl-first').disabled = currentPage === 1;
		document.querySelector('.pagination-ctrl-prev').disabled = currentPage === 1;
		document.querySelector('.pagination-ctrl-next').disabled = currentPage === totalPages;
		document.querySelector('.pagination-ctrl-last').disabled = currentPage === totalPages;
	};

	var gotoPage = function(pageNumber, scrollId) {
		if (typeof (pageHistory[pageNumber]) != 'undefined') {
			setParseResultsContents(pageNumber, scrollId);
		} else {
			const messageCenter = document.querySelector('.message-center');
			messageCenter.classList.remove('hiding');
            messageCenter.textContent = `Fetching page ${pageNumber}…`;
            fetch('data' + pageNumber + '.html')
                .then(res => res.text())
                .then((text) => {
                    pageHistory[currentPage] = text;
                    setParseResultsContents(currentPage, scrollId);
	                messageCenter.classList.add('hiding');
                })
                .catch((e) => {
					console.error(e);
                    messageCenter.classList.add('danger');
					messageCenter.textContent = `Failed to fetch page ${pageNumber}`;
                });
		}
	};

	var setParseResultsContents = function(pageNumber, scrollId) {
        document.getElementById('parse-results').innerHTML = pageHistory[pageNumber];
		updatePagination();

		if (scrollId) {
			scrollTo(scrollId);
		}
	};

	const scrollTo = (scrollId) => {
		const el = document.getElementById(scrollId);
		if (el) {
			el.scrollIntoView();
		}
	};

	var previousPage = function() {
		if (currentPage - 1 > 0) {
			currentPage--;
			gotoPage(currentPage);
		}
	};

	var nextPage = function() {
		if (currentPage + 1 <= numPages) {
			currentPage++;
			gotoPage(currentPage);
		}
	};

    window.addEventListener('DOMContentLoaded', init, {
        once: true,
    });
}());
