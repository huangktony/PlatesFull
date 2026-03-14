/**
 * PlatesFull — Main Application JavaScript
 * Pure vanilla JS replacing all React interactivity.
 */

/* ═══════════════════════════════════════════════════════════════
   MOBILE MENU
   ═══════════════════════════════════════════════════════════════ */
function toggleMobileMenu() {
  const nav = document.getElementById('main-nav');
  const btn = document.querySelector('.header-menu-btn');
  if (!nav) return;
  nav.classList.toggle('nav-open');
  btn.setAttribute('aria-expanded', nav.classList.contains('nav-open'));
}

// Close mobile menu when clicking a link
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('#main-nav .nav-link').forEach(function (link) {
    link.addEventListener('click', function () {
      var nav = document.getElementById('main-nav');
      if (nav) nav.classList.remove('nav-open');
    });
  });
});

/* ═══════════════════════════════════════════════════════════════
   CITY ROTATOR (Homepage hero)
   ═══════════════════════════════════════════════════════════════ */
var PF_CITIES = [
  'Austin', 'Cedar Park', 'Georgetown', 'Leander', 'Round Rock',
  'Pflugerville', 'San Antonio', 'Dallas', 'Houston', 'San Diego',
  'New York', 'Miami'
];

function initCityRotator() {
  var els = document.querySelectorAll('.js-rotating-city');
  if (!els.length) return;

  var idx = 0;
  setInterval(function () {
    els.forEach(function (el) { el.classList.add('fading'); });
    setTimeout(function () {
      idx = (idx + 1) % PF_CITIES.length;
      els.forEach(function (el) {
        el.textContent = PF_CITIES[idx];
        el.classList.remove('fading');
      });
    }, 200);
  }, 2000);
}

/* ═══════════════════════════════════════════════════════════════
   SCROLL-IN ANIMATIONS (IntersectionObserver)
   ═══════════════════════════════════════════════════════════════ */
function initScrollAnimations() {
  var sections = document.querySelectorAll('.fade-in-section');
  if (!sections.length) return;

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('fade-in-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  sections.forEach(function (el) { observer.observe(el); });
}

/* ═══════════════════════════════════════════════════════════════
   FAQ ACCORDION
   ═══════════════════════════════════════════════════════════════ */
function initFaqAccordion() {
  document.querySelectorAll('.faq-question').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.faq-item');
      var isOpen = item.classList.contains('open');

      // Close all
      document.querySelectorAll('.faq-item.open').forEach(function (openItem) {
        openItem.classList.remove('open');
        openItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
      });

      // Toggle current
      if (!isOpen) {
        item.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });
}

/* ═══════════════════════════════════════════════════════════════
   STAR RENDERER
   ═══════════════════════════════════════════════════════════════ */
function renderStars(count) {
  var html = '';
  for (var i = 0; i < Math.round(count); i++) {
    html += '<span style="color:var(--color-accent)">★</span>';
  }
  return html;
}

/* ═══════════════════════════════════════════════════════════════
   BOOK NOW MODAL (Multi-step quote form)
   ═══════════════════════════════════════════════════════════════ */
var QUOTE_STEPS = [
  { step:1, title:'Event Type', description:'What kind of experience are you looking for?', type:'select', name:'eventType', placeholder:'Select an event type…', required:true, options:['Single Service','Multiple Services'] },
  { step:2, title:"What's the occasion?", description:'What are you celebrating or looking forward to?', type:'select', name:'occasion', placeholder:'Select an occasion…', required:true, options:['Birthday','Bachelorette / Bachelor Party','Friends Gathering','Romantic Dinner','Corporate Event','Family Reunion','Other'] },
  { step:3, title:'Where will the event take place?', description:'Enter 5 digits of your postcode or your city name.', type:'input', name:'location', inputType:'text', placeholder:'Enter five digits of your postcode or your city name', required:true },
  { step:4, title:'What are you looking for?', description:'Tell us more about the experience you want to have.', type:'select', name:'experienceType', placeholder:'Select an experience type…', required:true, options:['Personal Chef','Party Helper'] },
  { step:5, title:'How many guests will be attending?', type:'select', name:'guestCount', placeholder:'Select number of guests…', required:true, options:['2 guests ($130+)','3 - 5 guests ($115+)','6 - 10 guests ($100+)','11 - 20 guests ($100+)','20+ guests ($80+)'] },
  { step:6, title:'Meal Timing', description:'When would you like to have your meal?', type:'select', name:'mealTiming', placeholder:'Select meal timing…', required:true, options:['Brunch','Lunch','Dinner'] },
  { step:7, title:'What are you craving for', description:'Any specific cuisines, dishes, or dietary preferences?', type:'select', name:'cuisinePreferences', placeholder:'Select cuisine preferences…', required:true, options:['Italian','Mediterranean','Asian','American','French','Japanese','Other'] },
  { step:8, title:'Preferred Date', description:'When would you like the chef to come?', type:'calendar', name:'eventDate', required:true },
  { step:9, title:'Any Dietary Restrictions or Allergies?', description:'Please let us know if you or your guests have any dietary restrictions or allergies.', type:'select', name:'dietaryRestrictions', placeholder:'Select dietary restrictions…', required:true, options:['Gluten-Free','Vegan','Vegetarian','Kosher','Halal','No Restrictions'] },
  { step:10, title:'Choose Your Package', description:'Select the package that best suits your needs.', type:'select', name:'packageType', placeholder:'Select a package…', required:true, options:['$50 – $75 per person','$75 – $100 per person','$100 – $150 per person','$150+ per person'] },
  { step:11, title:'Tell us more about your event', description:'Any additional details or special requests?', type:'textarea', name:'additionalDetails', placeholder:'Enter any additional details or special requests here…', required:true }
];

var quoteState = { currentStep: 0, results: {}, submitted: false, chefName: '', chefId: '' };

function buildEmptyResults() {
  var r = {};
  QUOTE_STEPS.forEach(function (s) { r[s.name] = ''; });
  return r;
}

function openBookNowModal(chefName, chefId) {
  quoteState.currentStep = 0;
  quoteState.results = buildEmptyResults();
  quoteState.submitted = false;
  quoteState.chefName = chefName || '';
  quoteState.chefId = chefId || '';
  renderQuoteModal();
  document.getElementById('quote-overlay').classList.remove('hidden');
  document.body.style.overflow = 'hidden';
}

function closeQuoteModal() {
  var overlay = document.getElementById('quote-overlay');
  if (overlay) overlay.classList.add('hidden');
  document.body.style.overflow = '';
}

function renderQuoteModal() {
  var overlay = document.getElementById('quote-overlay');
  if (!overlay) return;

  if (quoteState.submitted) {
    overlay.innerHTML = '<div class="quote-modal" onclick="event.stopPropagation()">' +
      '<button type="button" class="quote-close-btn" onclick="closeQuoteModal()" aria-label="Close">&times;</button>' +
      '<div class="quote-success"><span class="quote-success-icon">&#10003;</span><h2>Thank you!</h2>' +
      '<p>We\'ve received your booking request. A member of our team will be in touch within 24 hours.</p>' +
      '<button type="button" class="btn btn-primary" onclick="closeQuoteModal()">Close</button></div></div>';
    return;
  }

  var step = QUOTE_STEPS[quoteState.currentStep];
  var total = QUOTE_STEPS.length;
  var pct = ((quoteState.currentStep + 1) / total * 100).toFixed(0);

  var fieldHtml = '';
  if (step.type === 'select') {
    fieldHtml = '<div class="quote-field">' + (step.label ? '<label class="quote-label">' + step.label + '</label>' : '') +
      '<select class="form-select quote-select" id="quote-field-' + step.name + '" onchange="quoteState.results[\'' + step.name + '\']=this.value">' +
      '<option value="">' + (step.placeholder || 'Select…') + '</option>';
    step.options.forEach(function (opt) {
      fieldHtml += '<option value="' + opt + '"' + (quoteState.results[step.name] === opt ? ' selected' : '') + '>' + opt + '</option>';
    });
    fieldHtml += '</select></div>';
  } else if (step.type === 'textarea') {
    fieldHtml = '<div class="quote-field">' + (step.label ? '<label class="quote-label">' + step.label + '</label>' : '') +
      '<textarea class="form-input quote-textarea" rows="4" placeholder="' + (step.placeholder || '') + '" id="quote-field-' + step.name + '" oninput="quoteState.results[\'' + step.name + '\']=this.value">' + (quoteState.results[step.name] || '') + '</textarea></div>';
  } else if (step.type === 'calendar') {
    fieldHtml = '<div class="quote-field" style="display:flex;flex-direction:column;align-items:center">' +
      (step.label ? '<label class="quote-label">' + step.label + '</label>' : '') +
      '<div id="quote-calendar"></div></div>';
  } else {
    fieldHtml = '<div class="quote-field">' + (step.label ? '<label class="quote-label">' + step.label + '</label>' : '') +
      '<input type="' + (step.inputType || 'text') + '" class="form-input quote-input" placeholder="' + (step.placeholder || '') + '" value="' + (quoteState.results[step.name] || '') + '" id="quote-field-' + step.name + '" oninput="quoteState.results[\'' + step.name + '\']=this.value"></div>';
  }

  var dotsHtml = '<div class="quote-dots">';
  for (var i = 0; i < total; i++) {
    dotsHtml += '<span class="quote-dot' + (i === quoteState.currentStep ? ' active' : '') + (i < quoteState.currentStep ? ' done' : '') + '"></span>';
  }
  dotsHtml += '</div>';

  var chefLine = quoteState.chefName ? '<p class="quote-chef-name" style="font-size:0.85rem;color:var(--color-text-muted);margin-bottom:0.5rem">Booking for: <strong>' + quoteState.chefName + '</strong></p>' : '';

  overlay.innerHTML = '<div class="quote-modal" onclick="event.stopPropagation()">' +
    '<button type="button" class="quote-close-btn" onclick="closeQuoteModal()" aria-label="Close">&times;</button>' +
    '<div class="quote-progress"><div class="quote-progress-bar" style="width:' + pct + '%"></div></div>' +
    '<p class="quote-step-indicator">Step ' + (quoteState.currentStep + 1) + ' of ' + total + '</p>' +
    chefLine +
    '<h2 class="quote-step-title">' + step.title + '</h2>' +
    (step.description ? '<p class="quote-step-desc">' + step.description + '</p>' : '') +
    '<div class="quote-body">' + fieldHtml + '</div>' +
    '<div class="quote-nav">' +
    '<button type="button" class="btn btn-outline quote-nav-btn" onclick="quoteBack()"' + (quoteState.currentStep === 0 ? ' disabled' : '') + '>Back</button>' +
    (quoteState.currentStep < total - 1
      ? '<button type="button" class="btn btn-primary quote-nav-btn" onclick="quoteNext()" id="quote-next-btn">Next</button>'
      : '<button type="button" class="btn btn-primary quote-nav-btn" onclick="quoteSubmit()" id="quote-next-btn">Book Now</button>') +
    '</div>' + dotsHtml + '</div>';

  if (step.type === 'calendar') {
    setTimeout(function () { renderPfCalendar('quote-calendar', quoteState.results[step.name], function (dateStr) { quoteState.results[step.name] = dateStr; }); }, 10);
  }

  updateQuoteNextBtn();
}

function quoteBack() { if (quoteState.currentStep > 0) { quoteState.currentStep--; renderQuoteModal(); } }
function quoteNext() { if (isQuoteStepValid()) { quoteState.currentStep++; renderQuoteModal(); } }
function quoteSubmit() {
  if (!isQuoteStepValid()) return;
  quoteState.results.chef = quoteState.chefName;
  quoteState.results.chef_id = quoteState.chefId;
  console.log('Book Now form results:', quoteState.results);
  quoteState.submitted = true;
  renderQuoteModal();
}

function isQuoteStepValid() {
  var step = QUOTE_STEPS[quoteState.currentStep];
  if (!step.required) return true;
  var val = quoteState.results[step.name];
  return val && val.toString().trim() !== '';
}

function updateQuoteNextBtn() {
  var btn = document.getElementById('quote-next-btn');
  if (btn) btn.disabled = !isQuoteStepValid();
}

/* ═══════════════════════════════════════════════════════════════
   MINI CALENDAR (replaces react-calendar)
   ═══════════════════════════════════════════════════════════════ */
function renderPfCalendar(containerId, selectedDate, onSelect) {
  var container = document.getElementById(containerId);
  if (!container) return;

  var now = new Date();
  var viewMonth = selectedDate ? new Date(selectedDate + 'T00:00:00') : new Date(now.getFullYear(), now.getMonth(), 1);
  var month = viewMonth.getMonth();
  var year = viewMonth.getFullYear();

  function render() {
    var firstDay = new Date(year, month, 1).getDay();
    var daysInMonth = new Date(year, month + 1, 0).getDate();
    var monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    var dayNames = ['Su','Mo','Tu','We','Th','Fr','Sa'];

    var html = '<div class="pf-calendar">' +
      '<div class="pf-calendar-nav">' +
      '<button type="button" onclick="pfCalNav(\'' + containerId + '\',-1)">‹</button>' +
      '<span>' + monthNames[month] + ' ' + year + '</span>' +
      '<button type="button" onclick="pfCalNav(\'' + containerId + '\',1)">›</button></div>' +
      '<div class="pf-calendar-weekdays">';
    dayNames.forEach(function (d) { html += '<div>' + d + '</div>'; });
    html += '</div><div class="pf-calendar-days">';

    for (var e = 0; e < firstDay; e++) html += '<button type="button" class="pf-calendar-day empty" disabled>&nbsp;</button>';

    var todayStr = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');

    for (var d = 1; d <= daysInMonth; d++) {
      var dateStr = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
      var dateObj = new Date(year, month, d);
      var isPast = dateObj < new Date(now.getFullYear(), now.getMonth(), now.getDate());
      var isToday = dateStr === todayStr;
      var isSel = dateStr === selectedDate;
      var cls = 'pf-calendar-day';
      if (isPast) cls += ' disabled';
      if (isToday) cls += ' today';
      if (isSel) cls += ' selected';

      if (isPast) {
        html += '<button type="button" class="' + cls + '" disabled>' + d + '</button>';
      } else {
        html += '<button type="button" class="' + cls + '" onclick="pfCalSelect(\'' + containerId + '\',\'' + dateStr + '\')">' + d + '</button>';
      }
    }
    html += '</div></div>';
    container.innerHTML = html;
  }

  container._calData = { month: month, year: year, selectedDate: selectedDate, onSelect: onSelect };
  render();
}

function pfCalNav(containerId, dir) {
  var container = document.getElementById(containerId);
  if (!container || !container._calData) return;
  var d = container._calData;
  d.month += dir;
  if (d.month < 0) { d.month = 11; d.year--; }
  if (d.month > 11) { d.month = 0; d.year++; }
  renderPfCalendar(containerId, d.selectedDate, d.onSelect);
  container._calData.month = d.month;
  container._calData.year = d.year;
}

function pfCalSelect(containerId, dateStr) {
  var container = document.getElementById(containerId);
  if (!container || !container._calData) return;
  container._calData.selectedDate = dateStr;
  if (container._calData.onSelect) container._calData.onSelect(dateStr);
  renderPfCalendar(containerId, dateStr, container._calData.onSelect);
  updateQuoteNextBtn();
}

/* ═══════════════════════════════════════════════════════════════
   MULTI-SELECT DROPDOWN (for Our Chefs filter)
   ═══════════════════════════════════════════════════════════════ */
function initMultiSelects() {
  document.querySelectorAll('.js-multiselect').forEach(function (wrapper) {
    var trigger = wrapper.querySelector('.ms-trigger');
    var dropdown = wrapper.querySelector('.ms-dropdown');
    if (!trigger || !dropdown) return;

    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = !dropdown.classList.contains('hidden');
      // Close all other dropdowns
      document.querySelectorAll('.ms-dropdown').forEach(function (d) { d.classList.add('hidden'); });
      document.querySelectorAll('.ms-arrow').forEach(function (a) { a.classList.remove('ms-arrow-up'); });
      if (!isOpen) {
        dropdown.classList.remove('hidden');
        trigger.querySelector('.ms-arrow').classList.add('ms-arrow-up');
      }
    });
  });

  // Close dropdowns when clicking outside
  document.addEventListener('click', function () {
    document.querySelectorAll('.ms-dropdown').forEach(function (d) { d.classList.add('hidden'); });
    document.querySelectorAll('.ms-arrow').forEach(function (a) { a.classList.remove('ms-arrow-up'); });
  });
}

/* ═══════════════════════════════════════════════════════════════
   PRICING CALCULATOR
   ═══════════════════════════════════════════════════════════════ */
function estimatePrice(guests, service, frequency) {
  var base = 80;
  if (service === 'Event Catering') base = 200;
  else if (service === 'Holiday Dining') base = 150;
  else if (service === 'Private Dinner') base = 120;
  var perGuest = base * 0.15;
  var total = base + guests * perGuest;
  if (frequency === 'Weekly') total *= 0.85;
  if (frequency === 'Monthly') total *= 3.2;
  return { low: Math.round(total * 0.9), high: Math.round(total * 1.15) };
}

/* ═══════════════════════════════════════════════════════════════
   ESCAPE KEY => close modal
   ═══════════════════════════════════════════════════════════════ */
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') closeQuoteModal();
});

/* ═══════════════════════════════════════════════════════════════
   INIT ON DOM READY
   ═══════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function () {
  initCityRotator();
  initScrollAnimations();
  initFaqAccordion();
  initMultiSelects();
});
