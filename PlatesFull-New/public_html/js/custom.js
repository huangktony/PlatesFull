// Window Load
window.addEventListener("load", () => {
    preloader();
    navbar();
});

// Window Scroll
window.addEventListener("scroll", () => {
    navbar();
    $(".search-input").removeClass("show");
});

// Preloader
function preloader() {
	$('.preloader').delay(0).fadeOut();
};

// Sticky Navbar & Scroll Top Button
function navbar() {
    if($(window).scrollTop() >= 10) {
        $(".header, .scroll-top").addClass("sticky");
    } 
    else {
        $(".header, .scroll-top").removeClass("sticky");
    }
}

// Toggle Menu
function toggleMenu() {
    $(".menu").toggleClass("show");
}

// Toggle Filter
function toggleFilter(id) {
    $('.filter-dialog').toggleClass('active');
}
function toggleFilterItem(id) {
    $(id).toggleClass('active');
}

// Select Input
const select = document.querySelectorAll('.select');
select.forEach(select => {

    const selectInput = select.querySelector('.select-input');
    const selectDropdown = select.querySelector('.select-dropdown');
    const selectOption = select.querySelectorAll('.select-dropdown .select-option');

    selectInput.addEventListener('click', () => {
        select.classList.toggle('active');
        selectDropdown.classList.toggle('drop');
    });

    selectOption.forEach(option => {
        option.addEventListener('click', () => {
            selectInput.value = option.innerText;
            select.classList.remove('active');
            selectDropdown.classList.remove('drop');
            
            selectOption.forEach(option => {
                option.classList.remove('active');
            });
            option.classList.add('active');
        });
    });
});

// Range Input
const rangeInput = document.querySelectorAll(".range-input input"),
priceInput = document.querySelectorAll(".price-input input"),
range = document.querySelector(".slider .progress");
let priceGap = 500;
priceInput.forEach(input =>{
    input.addEventListener("input", e =>{
        let minPrice = parseInt(priceInput[0].value),
        maxPrice = parseInt(priceInput[1].value);
        
        if((maxPrice - minPrice >= priceGap) && maxPrice <= rangeInput[1].max){
            if(e.target.className === "input-min"){
                rangeInput[0].value = minPrice;
                range.style.left = ((minPrice / rangeInput[0].max) * 100) + "%";
            }else{
                rangeInput[1].value = maxPrice;
                range.style.right = 100 - (maxPrice / rangeInput[1].max) * 100 + "%";
            }
        }
    });
});
rangeInput.forEach(input =>{
    input.addEventListener("input", e =>{
        let minVal = parseInt(rangeInput[0].value),
        maxVal = parseInt(rangeInput[1].value);
        if((maxVal - minVal) < priceGap){
            if(e.target.className === "range-min"){
                rangeInput[0].value = maxVal - priceGap
            }else{
                rangeInput[1].value = minVal + priceGap;
            }
        }else{
            priceInput[0].value = minVal;
            priceInput[1].value = maxVal;
            range.style.left = ((minVal / rangeInput[0].max) * 100) + "%";
            range.style.right = 100 - (maxVal / rangeInput[1].max) * 100 + "%";
        }
    });
});

// Number Input
function increase(id) {
    var count = $('.'+ id);
    if(count.val() == "") count.val(+1);
    else count.val(parseInt(count.val()) + 1);
}
function decrease(id) {
    var count = $('.'+ id);
    if(count.val() != 0) count.val(parseInt(count.val()) - 1);
    else count.val("0");
}

// Chef Wizard
let currentStep = 1;
const totalSteps = 4;
showStep(currentStep);
function showStep(step) {
    $('.event-booking-wizard').each(function(index) {
        $(this).toggleClass('active', index === step - 1);
    });
    $('.step-nav').each(function(index) {
        $(this).toggleClass('active', index === step - 1);
    });

    if(step === 1) $('#prevBtn').addClass('hide');
    else $('#prevBtn').removeClass('hide');

    if(step === 4) $('#nextBtn').addClass('hide');
    else $('#nextBtn').removeClass('hide');
  
    // $('#nextBtn').text(step === totalSteps ? 'Finish' : 'Next');
}
function nextStep() {
    if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
    }
}
function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
}

// Toggle Dialog
function toggleDialog(name) {
    var $dialog = $('.' + name).first();
    if ($dialog.prop('open')) {
        $dialog[0].close();
    } else {
        $dialog[0].showModal();
    }
}

$("#menu-btn").on("click", function() {
    if($("#menu-btn").is(":checked")) {
        $(".dashboard-sidebar").addClass("min");
        $(".sidebar-logo").attr("src", "assets/img/logo/favicon.png");
    } else {
        $(".dashboard-sidebar").removeClass("min");
        $(".sidebar-logo").attr("src", "assets/img/logo/logo-rounded.png");
    }
});

$(document).ready(function(){

    // Scroll Up
    if ($('.scroll-top').length) {
        $(".scroll-top").on('click', function () {
        var target = $(this).attr('data-target');
        $('html, body').animate({
            scrollTop: $(target).offset().top
        }, 0);
    
        });
    }

    // Chef page category scroll
    $(".list-item").on("click", function() {
        $(".list-item").removeClass("checked");
        $(this).addClass("checked");
    });
    const manageIcons = () => {
        if ($(".category-list").scrollLeft() >= 20) {
            $(".left-arrow").addClass("active");
        } else {
            $(".left-arrow").removeClass("active");
        }

        let maxScroll = $(".category-list")[0].scrollWidth - $(".category-list").width() - 20;
        if ($(".category-list").scrollLeft() >= maxScroll) {
            $(".right-arrow").removeClass("active");
        } else {
            $(".right-arrow").addClass("active");
        }
    };
    $(".right-arrow").on("click", function() {
        $(".category-list").scrollLeft($(".category-list").scrollLeft() + 200);
        manageIcons();
    });
    $(".left-arrow").on("click", function() {
        $(".category-list").scrollLeft($(".category-list").scrollLeft() - 200);
        manageIcons();
    });
    $(".category-list").on("scroll", manageIcons);

    // Chef Signup > Video Switch
    $('.videos .video').click(function(){
        $(this).addClass('active').siblings().removeClass('active');

        var src = $(this).children().attr('src');
        $('.main-video video').attr('src',src);
    });
    
    // City page scroll
    $(".city-list-item").on("click", function() {
        $(".city-list-item").removeClass("checked");
        $(this).addClass("checked");
    });
    const manageCIcons = () => {
        if ($(".city-category-list").scrollLeft() >= 20) {
            $(".left-arrow-city").addClass("active");
        } else {
            $(".left-arrow-city").removeClass("active");
        }

        let maxScroll = $(".city-category-list")[0].scrollWidth - $(".city-category-list").width() - 20;
        if ($(".city-category-list").scrollLeft() >= maxScroll) {
            $(".right-arrow-city").removeClass("active");
        } else {
            $(".right-arrow-city").addClass("active");
        }
    };
    $(".right-arrow-city").on("click", function() {
        $(".city-category-list").scrollLeft($(".city-category-list").scrollLeft() + 200);
        manageCIcons();
    });
    $(".left-arrow-city").on("click", function() {
        $(".city-category-list").scrollLeft($(".city-category-list").scrollLeft() - 200);
        manageCIcons();
    });
    $(".city-category-list").on("scroll", manageCIcons);

    // Chef Signup > Video Switch
    $('.videos .video').click(function(){
        $(this).addClass('active').siblings().removeClass('active');

        var src = $(this).children().attr('src');
        $('.main-video video').attr('src',src);
    });

    // Chef Profile > Review Toggle
    $('.review-item-text').each(function() {
        var container = $(this);
        var content = container.find('.content');
        var toggleBtn = container.find('.toggleBtn');
    
        if (content[0].scrollHeight > content.innerHeight()) {
          toggleBtn.show();
        } else {
          toggleBtn.hide();
        }
    
        toggleBtn.click(function() {
            content.toggleClass('truncate');
            if (content.hasClass('truncate')) {
                toggleBtn.text('...show more');
            } else {
                toggleBtn.text('show less');
            }
        });
    });
});