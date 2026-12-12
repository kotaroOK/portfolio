'use strict';

document.documentElement.classList.remove('no-js');

/* ---------------------------------------------
   ハンバーガーメニュー（SP）
--------------------------------------------- */
const initDrawer = () => {
  const toggle = document.querySelector('.header__toggle');
  const nav = document.getElementById('global-nav');
  if (!toggle || !nav) return;

  const setOpen = (open) => {
    // SPのヘッダーは追従しないので、開くときはページ先頭に戻してからドロワーを出す
    if (open) {
      window.scrollTo({ top: 0, behavior: 'instant' });
      // ヘッダーの上に説明帯があるので、ドロワーはヘッダーの下端から表示する
      nav.style.top = `${toggle.closest('.header').getBoundingClientRect().bottom}px`;
    }
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
    nav.classList.toggle('is-open', open);
    document.body.classList.toggle('is-locked', open);
  };

  toggle.addEventListener('click', () => {
    setOpen(toggle.getAttribute('aria-expanded') !== 'true');
  });

  // リンクを押したら閉じる
  nav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });

  // Escキーで閉じる
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false);
      toggle.focus();
    }
  });

  // PC幅に戻ったら閉じる
  window.matchMedia('(min-width: 768px)').addEventListener('change', (e) => {
    if (e.matches) setOpen(false);
  });
};

/* ---------------------------------------------
   メインビジュアルのスライダー
--------------------------------------------- */
const initSlider = () => {
  const hero = document.querySelector('.hero');
  if (!hero) return;

  const slides = hero.querySelectorAll('.hero__slide');
  const dots = hero.querySelectorAll('.hero__dot');
  const INTERVAL = 5000;
  let current = 0;
  let timer = null;

  const show = (index) => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
    dots.forEach((dot, i) => {
      dot.classList.toggle('is-active', i === current);
      if (i === current) {
        dot.setAttribute('aria-current', 'true');
      } else {
        dot.removeAttribute('aria-current');
      }
    });
  };

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const start = () => {
    if (reducedMotion) return;
    stop();
    timer = setInterval(() => show(current + 1), INTERVAL);
  };
  const stop = () => clearInterval(timer);

  hero.querySelector('.hero__arrow--prev').addEventListener('click', () => { show(current - 1); start(); });
  hero.querySelector('.hero__arrow--next').addEventListener('click', () => { show(current + 1); start(); });
  dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));

  // ホバー中・フォーカス中は自動再生を止める
  hero.addEventListener('mouseenter', stop);
  hero.addEventListener('mouseleave', start);
  hero.addEventListener('focusin', stop);
  hero.addEventListener('focusout', start);

  start();
};

/* ---------------------------------------------
   タブ切り替え（制作実績）
--------------------------------------------- */
const initTabs = () => {
  document.querySelectorAll('.tabs').forEach((tabs) => {
    const tabList = [...tabs.querySelectorAll('[role="tab"]')];

    const select = (tab) => {
      tabList.forEach((t) => {
        const selected = t === tab;
        t.classList.toggle('is-active', selected);
        t.setAttribute('aria-selected', String(selected));
        t.tabIndex = selected ? 0 : -1;
        const panel = document.getElementById(t.getAttribute('aria-controls'));
        panel.hidden = !selected;
        panel.classList.toggle('is-active', selected);
      });
    };

    tabList.forEach((tab, i) => {
      tab.addEventListener('click', () => select(tab));
      // 左右キーでタブ移動
      tab.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        const next = tabList[(i + (e.key === 'ArrowRight' ? 1 : -1) + tabList.length) % tabList.length];
        select(next);
        next.focus();
      });
    });
  });
};

/* ---------------------------------------------
   アコーディオン（よくある質問）
--------------------------------------------- */
const initAccordion = () => {
  document.querySelectorAll('.faq__question').forEach((button) => {
    button.addEventListener('click', () => {
      const expanded = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', String(!expanded));
      document.getElementById(button.getAttribute('aria-controls')).classList.toggle('is-open', !expanded);
    });
  });
};

/* ---------------------------------------------
   ページトップボタン
--------------------------------------------- */
const initPageTop = () => {
  const button = document.querySelector('.page-top');
  const hero = document.querySelector('.hero');
  if (!button || !hero) return;

  // メインビジュアルが見えなくなったら表示
  new IntersectionObserver(([entry]) => {
    button.classList.toggle('is-show', !entry.isIntersecting);
  }).observe(hero);
};

/* ---------------------------------------------
   スクロールでフェードイン
--------------------------------------------- */
const initFadeIn = () => {
  const targets = document.querySelectorAll('.js-fade');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { rootMargin: '0px 0px -10% 0px' });

  targets.forEach((el) => observer.observe(el));
};

/* ---------------------------------------------
   お問い合わせフォームの入力チェック
--------------------------------------------- */
const initForm = () => {
  const form = document.querySelector('.form');
  if (!form) return;

  const messages = {
    valueMissing: '入力してください。',
    typeMismatch: 'メールアドレスの形式で入力してください。',
  };

  const validate = (input) => {
    const error = input.parentElement.querySelector('.form__error');
    let message = '';
    if (input.validity.valueMissing) message = messages.valueMissing;
    else if (input.validity.typeMismatch) message = messages.typeMismatch;

    input.classList.toggle('is-invalid', message !== '');
    input.setAttribute('aria-invalid', String(message !== ''));
    if (error) error.textContent = message;
    return message === '';
  };

  const required = form.querySelectorAll('[required]');
  required.forEach((input) => {
    input.addEventListener('blur', () => validate(input));
    input.addEventListener('input', () => {
      if (input.classList.contains('is-invalid')) validate(input);
    });
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const results = [...required].map(validate);
    const firstInvalid = [...required].find((_, i) => !results[i]);
    const result = form.querySelector('.form__result');

    if (firstInvalid) {
      firstInvalid.focus();
      result.textContent = '';
      return;
    }
    // ポートフォリオ用のデモのため、実際には送信しない
    result.textContent = '送信ありがとうございました。（デモサイトのため、実際には送信されません）';
    form.reset();
  });
};

initDrawer();
initSlider();
initTabs();
initAccordion();
initPageTop();
initFadeIn();
initForm();
