<?php get_header(); ?>
<?php get_template_part( 'templates/header-block' ); ?>

<main id="main-content" role="main">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post(); ?>
        
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>

                <div class="content">
                    <?php the_content(); ?>
                </div>

                <?php
                // Если нужны комментарии на страницах
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
                ?>
            </article>

        <?php endwhile;
    else : ?>
        <p>Страница не найдена.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
