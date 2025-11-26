$(document).ready(function(){
    // Optional: toggle search bar or mobile cart here
});
$(document).ready(function(){
    // Toggle mobile search
    $("#mobileSearchIcon").click(function(){
        $("#mobileSearchForm").toggleClass("d-none");
        $("#mobileSearchForm input[name='q']").focus(); // focus input
    });
});
function updateCarousel(selectElem) {
    // Find the closest product card carousel
    var card = selectElem.closest('.product-card');
    var carousel = card.querySelector('.carousel');
    var carouselInstance = bootstrap.Carousel.getInstance(carousel);

    // If carousel instance doesn't exist, create it
    if (!carouselInstance) {
        carouselInstance = new bootstrap.Carousel(carousel);
    }

    // Move to the selected color index
    carouselInstance.to(parseInt(selectElem.value));
}
function updateCarousel(selectElem) {
    var card = selectElem.closest('.product-card'); // find the product card
    var carousel = card.querySelector('.carousel');
    var carouselInstance = bootstrap.Carousel.getInstance(carousel) || new bootstrap.Carousel(carousel);
    carouselInstance.to(parseInt(selectElem.value)); // go to the selected color index
}
