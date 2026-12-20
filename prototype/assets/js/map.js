'use strict';
// map.js: xarths ths dhmosias selidas me th vivliothhkh Leaflet kai plakidia OpenStreetMap.

// Suntetagmenes ths vivliothhkhs (gewgrafiko platos, mhkos).
const LIBRARY_LAT = 37.97945;
const LIBRARY_LNG = 23.72765;

const libraryMapElement = document.getElementById('library-map');

// To L einai to global object ths Leaflet. An den fortwthhke (p.x. xwris internet),
// emfanizoume mhnuma anti gia adeio kouti.
if (typeof L !== 'undefined') {
  // Dhmiourgia xarth kentrarismenou sth vivliothhkh, zoom 16 (epipedo geitonias).
  const libraryMap = L.map(libraryMapElement, { scrollWheelZoom: false }).setView([LIBRARY_LAT, LIBRARY_LNG], 16);

  // Tile layer tou OpenStreetMap. To attribution einai upoxrewtiko.
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(libraryMap);

  // Periexomeno tou popup me createElement + textContent (oxi HTML string).
  const popup = document.createElement('div');
  const title = document.createElement('strong');
  title.textContent = 'Δημοτική Βιβλιοθήκη';
  const address = document.createElement('p');
  address.textContent = 'Λεωφόρος Παιδείας 25, Αθήνα';
  popup.appendChild(title);
  popup.appendChild(address);

  // Marker sth thesh ths vivliothhkhs, me popup pou anoigei amesws.
  L.marker([LIBRARY_LAT, LIBRARY_LNG]).addTo(libraryMap).bindPopup(popup).openPopup();

  // To zoom me th rodela energopoieitai mono meta apo klik ston xarth,
  // wste to scroll ths selidas na mhn "kollaei" panw ston xarth.
  libraryMap.on('click', () => libraryMap.scrollWheelZoom.enable());
} else {
  libraryMapElement.textContent = 'Ο χάρτης δεν φορτώθηκε. Ελέγξτε τη σύνδεση στο internet.';
}
