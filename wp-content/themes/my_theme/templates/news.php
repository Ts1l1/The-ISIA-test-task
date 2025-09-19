<div class="info-block news">
    <div class="title">
        <h2>Новости</h2>
    </div>
    <div class="cards">
        <div class="posts">
            
    <div class="news-list">
        <?php
        $news_query = new WP_Query([
        'post_type' => 'post', // Или кастомный тип записи, если есть
        'posts_per_page' => 3,
        'category_name' => 'news', // если есть отдельная категория "news"
        ]);

        if ($news_query->have_posts()) :
        while ($news_query->have_posts()) : $news_query->the_post();
        ?>
            <div class="news-item">
                <div class="news-img">
                    <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                    <?php endif; ?>
                </div>

                <div class="news-content"> 
                    <div class="info">
                        <span class="news-date"><?php echo get_the_date('d / m / Y'); ?></span>
                        <h3 class="news-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                    </div>
                    <div class="btn-wrapper">
                        <a class="btn" href="<?php the_permalink(); ?>">
                            Читать
                            <span class="icon">
                                <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.125 7H14.875M14.875 7L9.71875 1.5M14.875 7L9.71875 12.5" 
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </a>
                    </div>

                </div>

            </div>
            
        <?php
        endwhile;
        wp_reset_postdata();
        endif;
        ?>
    </div>

    <div class="btn-wrapper all-news">
        <a class="btn" href="<?php echo get_permalink(get_option('page_for_posts')); ?>">
            перейти ко всем новостям 
            <span class="icon">
                <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.125 7H14.875M14.875 7L9.71875 1.5M14.875 7L9.71875 12.5" 
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </a>
    </div>


    </div>
</div>
            <!-- <div class="el">
                <img src="">
                <div class="info">
                    <span class="date"></span>
                    <span class="text">Развалить как СССР: в Штатах готовят рецепт победы над Китаем</span>
                    <div class="btn">
                        <button class="btn">
                            читать
                            <span class="icon">
                                <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.125 7H14.875M14.875 7L9.71875 1.5M14.875 7L9.71875 12.5" stroke="#0B1B68" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span> 
                        </button>
                    </div>
                </div>
            </div>
            <div class="el">
                <img src="">
                <div class="info">
                    <span class="date"></span>
                    <span class="text">Искусственный интеллект впервые разработал новый лекарственный препарат</span>
                    <div class="btn">
                        <button class="btn">
                            читать
                            <span class="icon">
                                <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.125 7H14.875M14.875 7L9.71875 1.5M14.875 7L9.71875 12.5" stroke="#0B1B68" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span> 
                        </button>
                    </div>
                </div>
            </div>
            <div class="el">
                <img src="">
                <div class="info">
                    <span class="date"></span>
                    <span class="text">Биоразлагаемые полимеры  для замены пластика: испытания в океане</span>
                    <div class="btn">
                        <button class="btn">
                            читать
                            <span class="icon">
                                <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.125 7H14.875M14.875 7L9.71875 1.5M14.875 7L9.71875 12.5" stroke="#0B1B68" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span> 
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="btn">
            <button class="btn">
                перейти ко всем новостям
                <span class="icon">
                    <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.125 7H14.875M14.875 7L9.71875 1.5M14.875 7L9.71875 12.5" stroke="#F5F7FA" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span> 
            </button>
        </div> -->
