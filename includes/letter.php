<?php
// Edit this text to make the letter your own.
$letterText = "To my dearest Kyla, My bestfriend, My baby, My love, My pretty baby, and My Soulmate,\n\nThis Christmas, I keep thinking about how lucky I am to have you beside me. The little things we share have become my favorite parts of every day. Baby,  I still cant believe that I have you baby, I cherished every moments in our lives beb, alaso know that I am always right here by your side langga ko, Ill make sure to keep you safe always and to protect you at all cost. Beb, no words can express how thank ful I am to you, Thank you for every laugh, every kind word, and every ordinary moment that feels a little more magical because it is ours. Grabe nga thankful ko to the point I cried that one night kay lord kay gi gaan yako the most precious gift I have ever received in my life baby. Stephen/babyboo will always be here for you okay? if may probs ka, just feel free to open up im willing to listen babyy, YOU ARE ALWAYS SAFE WITH ME. And for that, I LOVE YOU SO MUCH MY KYLAAAA. Merry Christmas babyyy and may God bless you always. MWAMWAMWAMWA\n\nYou are my favorite gift, today and always.\n\nAll my love XOXO,\nYour babyboo, Stephen <3";
?>
<div class="letter-experience">
    <div class="envelope-scene">
        <div class="envelope" id="envelope" aria-hidden="true">
            <div class="envelope-back"></div>
            <div class="letter-paper" id="letter-paper"><span class="paper-star" aria-hidden="true">✳</span></div>
            <div class="envelope-front"></div>
            <div class="envelope-flap"></div>
            <span class="envelope-seal" aria-hidden="true">✳</span>
        </div>
        <button class="button button-gold letter-button" id="open-letter" type="button" aria-expanded="false" aria-controls="letter-reveal">
            Open my letter <span aria-hidden="true">♡</span>
        </button>
    </div>
    <article class="letter-reveal" id="letter-reveal" aria-live="polite" hidden>
        <p class="letter-date">Christmas, with love</p>
        <p class="letter-copy" id="letter-copy" data-letter="<?= htmlspecialchars($letterText, ENT_QUOTES, 'UTF-8') ?>"></p>
        <span class="letter-endmark" aria-hidden="true">✳</span>
    </article>
</div>
