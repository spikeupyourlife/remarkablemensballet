<?php
/**
 * Self-hosted show reel: native <video>, no external players.
 * Expects: $album (a page holding show-reel.mp4 and show-reel-poster.jpg).
 * Optional: $caption (overrides the caption in show-reel.mp4.txt).
 */
$video = isset($album) && $album ? $album->videos()->first() : null;
if (!$video) return;
$poster = $album->file($video->name() . '-poster.jpg');
$cap = isset($caption) && $caption ? $caption : $video->caption()->value();
?>
<figure class="reel">
    <div class="reel__frame">
        <video controls playsinline preload="metadata" width="848" height="478"<?php if ($poster): ?> poster="<?= $poster->url() ?>"<?php endif ?> aria-label="<?= $video->alt()->or($album->title())->escape() ?>">
            <source src="<?= $video->url() ?>" type="video/mp4">
            <p>Your browser won't play this one. <a href="<?= $video->url() ?>">Download the video</a> instead.</p>
        </video>
    </div>
    <?php if ($cap): ?><figcaption class="reel__caption"><?= esc($cap) ?></figcaption><?php endif ?>
</figure>
