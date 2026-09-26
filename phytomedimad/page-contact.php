<?php
/*
Template Name: Contact
*/
get_header();
?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <header class="page-header">
            <div class="container">
                <h1><?php the_title(); ?></h1>
                <?php phytomedimad_render_breadcrumbs(); ?>
            </div>
        </header>

        <section class="section">
            <div class="container contact-grid">
                <aside class="sidebar-box">
                    <h3>Contact</h3>
                    <p>Pour toute question, demande d’information ou besoin de conseil, écrivez-nous.</p>
                    <?php $phone = phytomedimad_get_site_phone(); ?>
                    <?php $email = phytomedimad_get_site_email(); ?>
                    <?php if (!empty($phone)) : ?><p><strong>Téléphone :</strong> <?php echo esc_html($phone); ?></p><?php endif; ?>
                    <?php if (!empty($email)) : ?><p><strong>Email :</strong> <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p><?php endif; ?>
                    <?php get_template_part('template-parts/social-links'); ?>
                </aside>

                <div class="contact-form-wrap">
                    <?php if (!empty($_GET['contact']) && $_GET['contact'] === 'sent') : ?>
                        <p style="color: var(--color-primary-dark); font-weight: 700;">Votre message a bien été envoyé.</p>
                    <?php elseif (!empty($_GET['contact']) && $_GET['contact'] === 'error') : ?>
                        <p style="color: #a63f3f; font-weight: 700;">Veuillez remplir tous les champs obligatoires.</p>
                    <?php endif; ?>

                    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                        <?php wp_nonce_field('phytomedimad_contact', 'phytomedimad_contact_nonce'); ?>
                        <input type="hidden" name="action" value="phytomedimad_contact_form">
                        <input type="text" name="name" placeholder="Votre nom*" required>
                        <input type="email" name="email" placeholder="Votre email*" required>
                        <input type="text" name="subject" placeholder="Objet">
                        <textarea name="message" placeholder="Votre message*" required></textarea>
                        <button type="submit" class="btn btn-primary">Envoyer</button>
                    </form>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
