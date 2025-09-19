<?php get_header(); ?>
<?php get_template_part( 'templates/header-block' ); ?>


<main id="main-content">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h1><?php the_title(); ?></h1>

            <div class="meta">
                Опубликовано <?php the_time('d.m.Y'); ?> автором <?php the_author(); ?> в <?php the_category(', '); ?>
            </div>

            <div class="post-thumbnail">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large'); ?>
                <?php endif; ?>
            </div>

            <div class="content">
                <?php the_content(); ?>
            </div>

            <div class="tags">
                <?php the_tags('Теги: ', ', ', ''); ?>
            </div>
        </article>

        <nav class="post-navigation">
            <div class="prev"><?php previous_post_link('&laquo; %link'); ?></div>
            <div class="next"><?php next_post_link('%link &raquo;'); ?></div>
        </nav>

        <?php if (comments_open() || get_comments_number()) : ?>
            <?php comments_template(); ?>
        <?php endif; ?>

    <?php endwhile; else : ?>
        <p>Пост не найден.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
