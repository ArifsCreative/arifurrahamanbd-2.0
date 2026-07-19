<?php
/*
Template Name: My Expertise
Template Post Type: page
*/
get_header();

function myexp_get_meta($key, $default = '')
{
    $value = get_post_meta(get_the_ID(), $key, true);
    return ($value !== '') ? $value : $default;
}


function myexp_get_card_tags($card_number, $default_tags = [])
{
    $tags = get_post_meta(get_the_ID(), "_myexp_card_{$card_number}_tags", true);

    if (is_array($tags) && !empty($tags)) {
        return array_values(array_filter($tags));
    }

    // Backward compatibility for old Tag 1, Tag 2, Tag 3 fields.
    $old_tags = [];
    for ($i = 1; $i <= 3; $i++) {
        $old_tag = get_post_meta(get_the_ID(), "_myexp_card_{$card_number}_tag{$i}", true);
        if (!empty($old_tag)) {
            $old_tags[] = $old_tag;
        }
    }

    return !empty($old_tags) ? $old_tags : $default_tags;
}

$label = myexp_get_meta('_myexp_label', 'What I Do');
$title = myexp_get_meta('_myexp_title', "My Working Fields\n& Expertise");
$description = myexp_get_meta('_myexp_description', 'I work across web development, Generative AI solutions, automation systems, creative design, and ecommerce growth.');

$hero_image_id  = myexp_get_meta('_myexp_hero_image_id', '');
$hero_image_url = $hero_image_id ? wp_get_attachment_image_url($hero_image_id, 'full') : '';

$cards = [
    [
        'icon'  => myexp_get_meta('_myexp_card_1_icon', '💻'),
        'title' => myexp_get_meta('_myexp_card_1_title', 'Web Development'),
        'desc'  => myexp_get_meta('_myexp_card_1_desc', 'Building fast, responsive, and modern websites with clean structure and smooth user experience.'),
        'tags'  => myexp_get_card_tags(1, ['WordPress', 'PHP', 'Frontend']),
    ],
    [
        'icon'  => myexp_get_meta('_myexp_card_2_icon', '🧠'),
        'title' => myexp_get_meta('_myexp_card_2_title', 'Generative AI Engineer'),
        'desc'  => myexp_get_meta('_myexp_card_2_desc', 'Creating AI-powered solutions, prompt systems, and custom workflows for modern digital products.'),
        'tags'  => myexp_get_card_tags(2, ['OpenAI', 'LLM', 'Prompting']),
    ],
    [
        'icon'  => myexp_get_meta('_myexp_card_3_icon', '⚙️'),
        'title' => myexp_get_meta('_myexp_card_3_title', 'AI Automation'),
        'desc'  => myexp_get_meta('_myexp_card_3_desc', 'Designing connected systems that save time, reduce manual work, and improve business flow.'),
        'tags'  => myexp_get_card_tags(3, ['API', 'Automation', 'Workflows']),
    ],
    [
        'icon'  => myexp_get_meta('_myexp_card_4_icon', '🎨'),
        'title' => myexp_get_meta('_myexp_card_4_title', 'Graphic Design'),
        'desc'  => myexp_get_meta('_myexp_card_4_desc', 'Crafting visual assets, branding elements, and polished graphics for digital presentation.'),
        'tags'  => myexp_get_card_tags(4, ['Branding', 'Creative', 'Visuals']),
    ],
];

$bottom_projects = myexp_get_meta('_myexp_bottom_projects', '20+');
$bottom_text_1   = myexp_get_meta('_myexp_bottom_text_1', 'Projects Completed');
$bottom_text_2   = myexp_get_meta('_myexp_bottom_text_2', 'Multi-Skilled Digital Specialist');
$bottom_text_3   = myexp_get_meta('_myexp_bottom_text_3', 'Creative + Technical Solver');
?>

<main id="primary" class="site-main my-expertise-page">
    <section class="expertise-hero-section">
        <div class="myexp-container">
            <div class="expertise-panel">

                <span class="panel-orb orb-1"></span>
                <span class="panel-orb orb-2"></span>

                <div class="expertise-top-row">
                    <div class="expertise-content-col">
                        <?php if (!empty($label)) : ?>
                            <span class="expertise-kicker"><?php echo esc_html($label); ?></span>
                        <?php endif; ?>

                        <?php if (!empty($title)) : ?>
<h1 class="expertise-title">
    <?php
    $words = preg_split('/\s+/', trim($title));

    if (count($words) > 3) {
        $first_line  = implode(' ', array_slice($words, 0, 3));
        $second_line = implode(' ', array_slice($words, 3));

        echo '<span class="title-line-1">' . esc_html($first_line) . '</span>';
        echo '<span class="title-line-2">' . esc_html($second_line) . '</span>';
    } else {
        echo '<span class="title-line-1">' . esc_html($title) . '</span>';
    }
    ?>
</h1>
                        <?php endif; ?>

                        <?php if (!empty($description)) : ?>
<div class="expertise-text">
    <?php echo wpautop(esc_html($description)); ?>
</div>
                        <?php endif; ?>
                    </div>

                    <div class="expertise-visual-col">
                        <?php if ($hero_image_url) : ?>
                            <div class="expertise-hero-media has-image">
                                <div class="hero-glow glow-one"></div>
                                <div class="hero-glow glow-two"></div>
                                <img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr(wp_strip_all_tags(str_replace("\n", ' ', $title))); ?>">
                            </div>
                        <?php else : ?>
                            <div class="expertise-hero-media">
                                <div class="hero-glow glow-one"></div>
                                <div class="hero-glow glow-two"></div>

                                <div class="hero-illustration">
                                    <div class="hero-laptop">
                                        <div class="laptop-topbar">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </div>

                                        <div class="laptop-screen">
                                            <div class="screen-line line-short"></div>
                                            <div class="screen-line line-mid"></div>
                                            <div class="screen-line line-long"></div>
                                            <div class="screen-line line-mid"></div>
                                            <div class="screen-line line-short"></div>
                                        </div>
                                    </div>

                                    <div class="brain-orb"></div>
                                    <div class="floating-shape shape-gear-big">⚙</div>
                                    <div class="floating-shape shape-gear-small">⚙</div>
                                    <div class="floating-shape shape-cube"></div>
                                    <div class="floating-shape shape-dot"></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="expertise-card-grid">
                    <?php foreach ($cards as $index => $card) : ?>
                        <article class="expertise-card-item expertise-card-<?php echo esc_attr($index + 1); ?>">
                            <div class="card-top-line"></div>

                            <div class="card-icon-wrap">
                                <?php echo esc_html($card['icon']); ?>
                            </div>

                            <h3 class="card-heading"><?php echo esc_html($card['title']); ?></h3>
                            <p class="card-copy"><?php echo esc_html($card['desc']); ?></p>

                            <div class="card-tag-list">
                                <?php if (!empty($card['tags']) && is_array($card['tags'])) : ?>
                                    <?php foreach ($card['tags'] as $tag) : ?>
                                        <?php if (!empty($tag)) : ?>
                                            <span><?php echo esc_html($tag); ?></span>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="expertise-bottom-bar">
                    <span><strong><?php echo esc_html($bottom_projects); ?></strong> <?php echo esc_html($bottom_text_1); ?></span>
                    <span class="bottom-divider"></span>
                    <span><?php echo esc_html($bottom_text_2); ?></span>
                    <span class="bottom-divider"></span>
                    <span><?php echo esc_html($bottom_text_3); ?></span>
                </div>

            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>