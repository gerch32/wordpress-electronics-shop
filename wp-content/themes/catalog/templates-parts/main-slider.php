<?php
// main-slider.php
?>

<div id="carouselWithControls" class="carousel slide carousel-main" data-bs-ride="carousel">
    <div class="carousel-inner carousel-inner-main">
        <div class="carousel-item carousel-item-1 d-flex active">
            <span alt="Slide 1" class="d-block w-100"><?php echo catalog_slid('volt-art-home') ?></span>
        </div>
        <div class="carousel-item carousel-item-2 d-flex">
            <span alt="Slide 2" class="d-block w-100"><?php echo catalog_slid('volt-art-laptop') ?></span>
        </div>
        <div class="carousel-item carousel-item-3 d-flex">
            <span alt="Slide 3" class="d-block w-100"><?php echo catalog_slid('volt-art-phones') ?></span>
        </div>
    </div>
    <a class="carousel-control-prev" href="#carouselWithControls" role="button" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselWithControls" role="button" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </a>
</div>