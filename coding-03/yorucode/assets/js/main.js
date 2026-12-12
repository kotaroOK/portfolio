'use strict';

document.documentElement.classList.remove('no-js');

/* ---------------------------------------------
   タブ切り替え（カリキュラム）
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
      // 左右キー・Home・Endでタブを移動
      tab.addEventListener('keydown', (e) => {
        const keys = {
          ArrowRight: i + 1,
          ArrowLeft: i - 1,
          Home: 0,
          End: tabList.length - 1,
        };
        if (!(e.key in keys)) return;
        e.preventDefault();
        const next = tabList[(keys[e.key] + tabList.length) % tabList.length];
        select(next);
        next.focus();
      });
    });
  });
};

/* ---------------------------------------------
   スライダー（受講生の声）
   スクロールスナップで動かし、矢印とドットを付ける。
   PCでは3列表示になり、操作部分はCSSで隠れる
--------------------------------------------- */
const initSlider = () => {
  document.querySelectorAll('[data-slider]').forEach((slider) => {
    const track = slider.querySelector('[data-slider-track]');
    const slides = [...track.children];
    const prev = slider.querySelector('[data-slider-prev]');
    const next = slider.querySelector('[data-slider-next]');
    const dotsWrap = slider.querySelector('[data-slider-dots]');

    // スライドの数だけドットを作る（WordPress化で件数が変わっても対応できる）
    const dots = slides.map((_, i) => {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'slider-nav__dot';
      dot.setAttribute('aria-label', `${i + 1}件目を表示`);
      dot.addEventListener('click', () => goTo(i));
      dotsWrap.append(dot);
      return dot;
    });

    const currentIndex = () => {
      const left = track.scrollLeft;
      let index = 0;
      let min = Infinity;
      slides.forEach((slide, i) => {
        const distance = Math.abs(slide.offsetLeft - track.offsetLeft - parseFloat(getComputedStyle(track).paddingLeft) - left);
        if (distance < min) {
          min = distance;
          index = i;
        }
      });
      return index;
    };

    const goTo = (index) => {
      const target = slides[Math.max(0, Math.min(index, slides.length - 1))];
      const padding = parseFloat(getComputedStyle(track).paddingLeft);
      track.scrollTo({ left: target.offsetLeft - track.offsetLeft - padding, behavior: 'smooth' });
    };

    const update = () => {
      const index = currentIndex();
      const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
      prev.disabled = index === 0 && track.scrollLeft < 2;
      next.disabled = atEnd;
      dots.forEach((dot, i) => {
        if (i === (atEnd ? slides.length - 1 : index)) {
          dot.setAttribute('aria-current', 'true');
        } else {
          dot.removeAttribute('aria-current');
        }
      });
    };

    prev.addEventListener('click', () => goTo(currentIndex() - 1));
    next.addEventListener('click', () => goTo(currentIndex() + 1));

    let ticking = false;
    track.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        update();
        ticking = false;
      });
    });
    window.addEventListener('resize', update);
    update();
  });
};

/* ---------------------------------------------
   アコーディオン（よくある質問）
   details要素を使い、開閉だけJSで高さをアニメーションさせる
--------------------------------------------- */
const initAccordion = () => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  document.querySelectorAll('.faq-item').forEach((details) => {
    const summary = details.querySelector('summary');
    const content = details.querySelector('.faq-item__a');
    let animation = null;

    summary.addEventListener('click', (e) => {
      if (reducedMotion.matches) return; // 動きを減らす設定なら標準の開閉のまま
      e.preventDefault();
      if (animation) animation.cancel();

      const opening = !details.open;
      if (opening) details.open = true;
      const height = content.offsetHeight;

      animation = content.animate(
        { height: opening ? ['0px', `${height}px`] : [`${height}px`, '0px'], opacity: opening ? [0, 1] : [1, 0] },
        { duration: 300, easing: 'ease-out' }
      );
      animation.onfinish = () => {
        if (!opening) details.open = false;
        animation = null;
      };
    });
  });
};

/* ---------------------------------------------
   追従する予約ボタン（SP）
   ファーストビューを過ぎたら表示し、予約フォームが見えている間は隠す
   （トップページにだけ出力している）
--------------------------------------------- */
const initFixedCta = () => {
  const cta = document.querySelector('.fixed-cta');
  const hero = document.querySelector('.hero');
  const form = document.querySelector('#counseling');
  if (!cta || !hero || !form) return;

  let heroVisible = true;
  let formVisible = false;
  const update = () => cta.classList.toggle('is-show', !heroVisible && !formVisible);

  new IntersectionObserver(([entry]) => {
    heroVisible = entry.isIntersecting;
    update();
  }).observe(hero);

  new IntersectionObserver(([entry]) => {
    formVisible = entry.isIntersecting;
    update();
  }).observe(form);
};

/* ---------------------------------------------
   スクロールでフェードイン
--------------------------------------------- */
const initFadeIn = () => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { rootMargin: '0px 0px -10% 0px' });

  document.querySelectorAll('.js-fade').forEach((el) => observer.observe(el));
};

/* ---------------------------------------------
   予約フォームの入力チェック（デモ用フォームのみ）
   Contact Form 7のフォームを使うときは、入力チェックと送信はContact Form 7が行う
--------------------------------------------- */
const initForm = () => {
  const form = document.querySelector('.js-demo-form');
  if (!form) return;
  const done = document.querySelector('.form-done');

  // 希望日は明日以降のみ選べるようにする
  const date = form.querySelector('#date');
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  const pad = (n) => String(n).padStart(2, '0');
  date.min = `${tomorrow.getFullYear()}-${pad(tomorrow.getMonth() + 1)}-${pad(tomorrow.getDate())}`;

  const messageFor = (input) => {
    const v = input.validity;
    if (v.valueMissing) {
      if (input.type === 'checkbox') return 'プライバシーポリシーへの同意が必要です。';
      if (input.type === 'radio') return 'いずれかを選択してください。';
      if (input.tagName === 'SELECT') return '時間帯を選択してください。';
      if (input.type === 'date') return '希望日を選択してください。';
      return '入力してください。';
    }
    if (v.typeMismatch) return 'メールアドレスの形式で入力してください（例：name@example.com）。';
    if (v.rangeUnderflow) return '明日以降の日付を選択してください。';
    if (v.badInput) return '正しい日付を入力してください。';
    return '';
  };

  // ラジオボタンはグループ単位でエラーを出す
  const errorTarget = (input) => (input.type === 'radio'
    ? input.closest('[data-required-group]')
    : input.closest('.form__col') || input.closest('.form__field'));

  const validate = (input) => {
    const message = messageFor(input);
    const wrap = errorTarget(input);
    const error = wrap.querySelector('.form__error');
    const invalid = message !== '';

    if (input.type === 'radio') {
      wrap.classList.toggle('is-invalid', invalid);
    } else {
      input.classList.toggle('is-invalid', invalid);
    }
    input.setAttribute('aria-invalid', String(invalid));
    if (error) error.textContent = message;
    return !invalid;
  };

  // 必須項目（ラジオはグループの先頭だけ）
  const fields = [...form.querySelectorAll('[required]')]
    .filter((input) => input.type !== 'radio' || form.querySelector(`[name="${input.name}"]`) === input);

  fields.forEach((input) => {
    const group = input.type === 'radio' ? form.querySelectorAll(`[name="${input.name}"]`) : [input];
    group.forEach((el) => {
      el.addEventListener('change', () => validate(input));
      el.addEventListener('blur', () => {
        if (el.type !== 'radio' && el.type !== 'checkbox') validate(input);
      });
      el.addEventListener('input', () => {
        if (el.classList.contains('is-invalid')) validate(input);
      });
    });
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const results = fields.map(validate);
    const firstInvalid = fields.find((_, i) => !results[i]);
    if (firstInvalid) {
      firstInvalid.focus();
      return;
    }
    // ポートフォリオ用のデモのため、実際には送信しない
    form.hidden = true;
    done.hidden = false;
    done.focus();
  });
};

/* ---------------------------------------------
   Contact Form 7のエラー文を、項目に合わせた文言にする（作例2のフォームとそろえる）
   Contact Form 7は「必須」のエラーが全項目共通の文言なので、表示されたあとに差し替える
--------------------------------------------- */
const initCf7Messages = () => {
  const form = document.querySelector('.form--cf7 form');
  if (!form) return;

  const messages = {
    'your-date': '希望日を選択してください。',
    'your-time': '時間帯を選択してください。',
    'your-level': 'いずれかを選択してください。',
    'your-agree': 'プライバシーポリシーへの同意が必要です。',
  };

  const replace = (tip) => {
    const wrap = tip.closest('[data-name]');
    const message = wrap && messages[wrap.dataset.name];
    if (message && tip.textContent !== message && tip.textContent === '入力してください。') {
      tip.textContent = message;
    }
  };

  new MutationObserver(() => {
    form.querySelectorAll('.wpcf7-not-valid-tip').forEach(replace);
  }).observe(form, { childList: true, subtree: true, characterData: true });
};

/* ---------------------------------------------
   作例のためリンク先がないリンク
--------------------------------------------- */
const initDummyLinks = () => {
  document.querySelectorAll('.js-dummy-link').forEach((link) => {
    link.addEventListener('click', (e) => e.preventDefault());
    link.title = '作例のためリンク先はありません';
  });
};

initTabs();
initSlider();
initAccordion();
initFixedCta();
initFadeIn();
initForm();
initCf7Messages();
initDummyLinks();
