<?php snippet('header') ?>
<?php
$heroImage = $page->images()->first();
$team = page('hall-of-fame');
$story = page('our-story');
$members = $team ? $team->children()->listed()->filterBy('showInList', true) : null;
$company = $members ? $members->filter(fn($p) => $p->isCurrent()->toBool()) : null;
$listedMembers = $members ? $members->filter(fn($p) => rmbIsListedPerson($p, $team)) : null;
$nextShow = page('performances')?->children()->listed()
    ->filter(fn($p) => $p->showDate()->toDate() >= time())->sortBy('showDate', 'asc')->first();
$press = page('press')?->children()->listed()->limit(10);
?>
<div class="curtain" aria-hidden="true"><span class="curtain__l"></span><span class="curtain__r"></span></div>

<section class="anniv anniv--v2">
    <?php if ($heroImage): ?>
        <picture class="anniv__bg">
            <source srcset="<?= $heroImage->resize(1920, 1280, 75)->url() ?>" media="(min-width: 900px)">
            <img src="<?= $heroImage->resize(900, 1100, 75)->url() ?>" alt="<?= $heroImage->alt()->or('The troupe in full costume, backstage')->escape() ?>" fetchpriority="high">
        </picture>
    <?php endif ?>
    <div class="anniv__veil" aria-hidden="true"></div>
    <div class="anniv__inner">
        <p class="kicker reveal">Queenstown · Est. 2006 · Very serious</p>
        <h1 class="mega reveal">
            <span class="mega__a">Remarkable</span>
            <span class="mega__b">Men's <em>Ballet</em></span>
        </h1>
        <div class="anniv__row reveal">
            <p class="anniv__blurb"><?= $page->heroBlurb()->escape() ?></p>
            <div class="seal seal--spin" aria-label="Twentieth anniversary, 2006 to 2026">
                <span class="seal__big">20</span><span class="seal__small">years</span><span class="seal__years">2006 · 2026</span>
            </div>
        </div>
        <div class="hero__ctas hero__ctas--left reveal">
            <a href="/hall-of-fame" class="btn btn--gold btn--lg">Enter the Hall of Fame</a>
            <a href="/join" class="btn btn--ghost btn--lg" data-confetti>Audition (if you dare)</a>
        </div>
    </div>
    <span class="scrollcue" aria-hidden="true">Scroll, gracefully</span>
</section>

<section class="showbar" aria-label="Christmas Show 2026">
    <div class="showbar__track">
        <p class="showbar__eyebrow">That's a wrap · Year 20</p>
        <p class="showbar__what"><strong>That's a wrap on year twenty.</strong> Thanks, Queenstown, for having us at the 20th Christmas Show on 5 and 6 December 2026. The shirts are at the dry cleaner. Dignity is beyond repair. <a href="#the-evidence">Watch the routine</a>.</p>
        <a class="btn btn--primary btn--sm" href="/join" data-confetti>Season 21 recruits wanted</a>
        <a class="showbar__men" href="https://christmasshow.co.nz" rel="noopener">christmasshow.co.nz →</a>
    </div>
</section>

<?php
// 2026 show reel and stills (Dec 2026). Pulls from the Gallery album, so the Panel stays the source of truth.
$show2026 = page('gallery/christmas-show-2026');
$reelCover = $show2026 ? $show2026->cover()->toFile() : null;
$stills = $show2026 ? $show2026->files()->template('image')->filter(fn($f) => !$reelCover || $f->id() !== $reelCover->id())->sortBy('sort', 'asc')->limit(2) : null;
?>
<?php if ($show2026 && $show2026->videos()->count()): ?>
<section class="showreel" id="the-evidence" aria-label="Christmas Show 2026 on film">
    <div class="showreel__inner">
        <header class="section-head">
            <p class="eyebrow">Christmas Show 2026 · Year twenty</p>
            <h2 class="display">The evidence</h2>
            <p class="section-head__blurb">Twenty years in, still pointing at the ceiling with total conviction. Here is the whole routine, front-on, for anyone who blinked.</p>
        </header>
        <?php snippet('show-reel', ['album' => $show2026]) ?>
        <?php if ($stills && $stills->count()): ?>
        <div class="showreel__stills">
            <?php foreach ($stills as $still): ?>
                <a class="showreel__still<?= $still->isPortrait() ? ' showreel__still--tall' : '' ?>" href="<?= $show2026->url() ?>">
                    <img src="<?= $still->resize(1200, 1200, 80)->url() ?>" alt="<?= $still->alt()->or($show2026->title())->escape() ?>" width="<?= $still->resize(1200, 1200)->width() ?>" height="<?= $still->resize(1200, 1200)->height() ?>" loading="lazy">
                    <?php if ($still->caption()->isNotEmpty()): ?><span class="showreel__cap"><?= $still->caption()->escape() ?></span><?php endif ?>
                </a>
            <?php endforeach ?>
        </div>
        <?php endif ?>
        <p class="section-cta"><a href="<?= $show2026->url() ?>" class="btn btn--outline">The 2026 album</a></p>
    </div>
</section>
<?php endif ?>

<section class="split">
    <div class="split__inner">
        <div class="split__big reveal"><span>A serious</span><span>endeavour.</span><em>Mostly.</em></div>
        <div class="split__text reveal">
            <p class="eyebrow">From the programme notes</p>
            <?= $page->introBody()->kt() ?>
        </div>
    </div>
</section>
<section hidden class="intro intro--programme">
    <div class="intro__inner">
        <p class="eyebrow">From the programme notes</p>
        <h2 class="intro__headline"><?= $page->introHeadline()->escape() ?></h2>
        <?= $page->introBody()->kt() ?>
    </div>
</section>

<?php snippet('next-show') ?>

<?php snippet('stats', ['story' => $story]) ?>

<?php if ($company && $company->count()): ?>
<section class="hof-strip" id="this-years-company">
    <div class="hof-strip__inner">
        <header class="section-head">
            <p class="eyebrow">Year twenty · 2026</p>
            <h2 class="display">This year's company</h2>
            <p class="section-head__blurb">The current line-up, including the person who has to teach them. Cards without a portrait still count: the butterfly is standing in until a photo arrives.</p>
        </header>
        <div class="tgrid">
            <?php foreach ($company as $person): ?><?php snippet('person-card', ['person' => $person]) ?><?php endforeach ?>
        </div>
        <p class="section-cta"><a href="/hall-of-fame" class="btn btn--outline">The full Hall of Fame (<?= $listedMembers->count() ?> cards)</a></p>
    </div>
</section>
<?php endif ?>

<?php snippet('milestones', ['story' => $story, 'more' => true]) ?>

<?php if ($press && $press->count()): ?>
<section class="marquee" aria-label="As seen in the press">
    <p class="eyebrow marquee__label">As seen in the press</p>
    <div class="marquee__viewport">
        <ul class="marquee__track">
            <?php foreach ([0, 1] as $dup): foreach ($press as $a): ?>
                <li<?= $dup ? ' aria-hidden="true"' : '' ?>><a href="<?= $a->url() ?>"<?= $dup ? ' tabindex="-1"' : '' ?>><span class="marquee__src"><?= $a->sourceName()->escape() ?></span> &ldquo;<?= $a->title()->escape() ?>&rdquo;</a></li>
            <?php endforeach; endforeach ?>
        </ul>
    </div>
</section>
<?php endif ?>

<section class="recruit ballet-gradient">
    <div class="recruit__inner">
        <h2>Could <em>you</em> be Remarkable?</h2>
        <p>No experience. No flexibility. No problem. We are always on the lookout for brave men of the Lakes District with a free week in December and a loose grip on dignity.</p>
        <a class="btn btn--gold btn--lg" href="/join" data-confetti>Read the audition requirements</a>
    </div>
</section>

<?php snippet('footer') ?>
