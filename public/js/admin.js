/* CADD CITY admin helpers: repeaters, image previews, icon previews, character counters */
(function () {
  'use strict';

  function renumber(repeater) {
    var rows = repeater.querySelectorAll(':scope [data-rows] > [data-row]');
    rows.forEach(function (row, i) {
      var num = row.querySelector('[data-row-number]');
      if (num) num.textContent = i + 1;
    });
    var count = repeater.querySelector('[data-count]');
    if (count) count.textContent = rows.length;
  }

  var uid = Date.now();

  document.addEventListener('click', function (e) {
    var add = e.target.closest('[data-add-row]');
    if (add) {
      var repeater = add.closest('[data-repeater]');
      var tpl = repeater.querySelector(':scope > template[data-template]');
      var index = 'n' + (uid++);
      var html = tpl.innerHTML.replace(/__INDEX__/g, index);
      var holder = document.createElement('div');
      holder.innerHTML = html.trim();
      var row = holder.firstElementChild;
      // unique ids for the new row
      row.querySelectorAll('[id]').forEach(function (el) {
        var newId = el.id + '_' + index;
        var label = row.querySelector('label[for="' + el.id + '"]');
        if (label) label.setAttribute('for', newId);
        el.id = newId;
      });
      repeater.querySelector(':scope [data-rows]').appendChild(row);
      renumber(repeater);
      var first = row.querySelector('input[type=text], textarea');
      if (first) first.focus();
      return;
    }

    var remove = e.target.closest('[data-remove-row]');
    if (remove) {
      var r = remove.closest('[data-repeater]');
      if (confirm('Remove this item?')) {
        remove.closest('[data-row]').remove();
        renumber(r);
      }
      return;
    }

    var move = e.target.closest('[data-move]');
    if (move) {
      var row2 = move.closest('[data-row]');
      if (move.dataset.move === 'up' && row2.previousElementSibling) {
        row2.parentNode.insertBefore(row2, row2.previousElementSibling);
      } else if (move.dataset.move === 'down' && row2.nextElementSibling) {
        row2.parentNode.insertBefore(row2.nextElementSibling, row2);
      }
      renumber(move.closest('[data-repeater]'));
    }
  });

  // Image preview (file chosen or URL typed)
  document.addEventListener('change', function (e) {
    if (e.target.matches('.image-file') && e.target.files && e.target.files[0]) {
      var thumb = e.target.closest('.image-field').querySelector('.image-thumb');
      var reader = new FileReader();
      reader.onload = function (ev) { thumb.innerHTML = '<img src="' + ev.target.result + '" alt="">'; };
      reader.readAsDataURL(e.target.files[0]);
    }
  });

  document.addEventListener('input', function (e) {
    if (e.target.matches('.image-url')) {
      var thumb = e.target.closest('.image-field').querySelector('.image-thumb');
      var v = e.target.value.trim();
      if (/^https?:\/\//i.test(v)) {
        thumb.innerHTML = '<img src="' + v.replace(/"/g, '&quot;') + '" alt="">';
      } else if (!v) {
        thumb.innerHTML = '<i class="fa-regular fa-image"></i>';
      }
    }
    if (e.target.matches('.icon-input')) {
      var prev = e.target.parentElement.querySelector('.icon-preview i');
      if (prev) {
        var v2 = e.target.value.trim();
        if (v2 && !/(^|\s)(fa-(solid|regular|brands|light|thin|duotone)|fas|far|fab|fal|fad)(\s|$)/.test(v2)) v2 = 'fa-solid ' + v2;
        prev.className = v2 || 'fa-solid fa-icons';
      }
    }
    if (e.target.matches('[data-counter]')) updateCounter(e.target);
  });

  function updateCounter(el) {
    var max = parseInt(el.dataset.counter, 10);
    var c = el._counter;
    if (!c) {
      c = document.createElement('div');
      c.className = 'char-counter';
      el.insertAdjacentElement('afterend', c);
      el._counter = c;
    }
    c.textContent = el.value.length + ' / ' + max;
    c.classList.toggle('over', el.value.length > max);
  }
  document.querySelectorAll('[data-counter]').forEach(updateCounter);
})();
