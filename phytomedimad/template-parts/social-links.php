<?php
$social_links = phytomedimad_get_social_links();
if (empty(array_filter($social_links))) {
    return;
}
?>
<ul class="social-list">
    <?php if (!empty($social_links['facebook'])) : ?><li><a href="<?php echo esc_url($social_links['facebook']); ?>" target="_blank" rel="noopener noreferrer">Facebook</a></li><?php endif; ?>
    <?php if (!empty($social_links['instagram'])) : ?><li><a href="<?php echo esc_url($social_links['instagram']); ?>" target="_blank" rel="noopener noreferrer">Instagram</a></li><?php endif; ?>
    <?php if (!empty($social_links['tiktok'])) : ?><li><a href="<?php echo esc_url($social_links['tiktok']); ?>" target="_blank" rel="noopener noreferrer">TikTok</a></li><?php endif; ?>
</ul>
