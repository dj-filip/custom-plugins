let countryBtns = document.querySelectorAll('div.ci-map__countries-list li');
let countryBoxes = document.querySelectorAll('div.ci-map__countries-box > div');
let countryLocationIcons = document.querySelectorAll('div.location-icon-wrap');
let countryBtnName, countryBoxName, countryLocationIconName, currentActiveBtn;

console.log(countryBtns);

countryBtns.forEach(countryBtn => {

  countryBtn.onclick = () => {
    currentActiveBtn = countryBtn.parentElement.querySelector('.ci-map__countries-list-active-country');
    currentActiveBtn && currentActiveBtn.classList.remove('ci-map__countries-list-active-country');
    countryBtn.classList.add('ci-map__countries-list-active-country');
    
    countryBtnName = countryBtn.querySelector('span').innerHTML.toLowerCase();
    countryBoxes.forEach(countryBox => {
      countryBoxName = countryBox.id.slice(0, -4);
      console.log(countryBtnName + ' ' + countryBoxName);
      if (countryBtnName == countryBoxName) {
        countryLocationIcons.forEach(countryLocationIcon => {
          countryLocationIconName = countryLocationIcon.id.slice(0, -13)
          if (countryBtnName == countryLocationIconName) {
            countryLocationIcon.querySelector('img').classList.add('ci-map-active-location-icon');
          } else {
            countryLocationIcon.querySelector('img').classList.remove('ci-map-active-location-icon');
          }
        });
        countryBox.classList.add('ci-map__countries-box-active-box');
      } else {
        countryBox.classList.remove('ci-map__countries-box-active-box')
      }
    })
  }
})
