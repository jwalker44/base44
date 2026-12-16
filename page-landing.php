<?php
/**
 * Template Name: Landing
 * Template Post Type: page
 *  @package Base44
 */

    get_header();
?>

    <?php include_once('parts/landing-hero.php'); ?>
    <?php include_once('parts/landing-tiers.php'); ?>
    <?php include_once('parts/landing-other.php'); ?>
    <?php include_once('parts/landing-durham.php'); ?>
    <?php include_once('parts/landing-footer.php'); ?>



    <section style=""></section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>    

<?php
    get_footer();
?>