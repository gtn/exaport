// This file is part of Exabis Eportfolio (extension for Moodle)
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
// (c) 2016 GTN - Global Training Network GmbH <office@gtn-solutions.com>.

function long_preview_show(i) {
  document.getElementById("short-preview-" + i).style.display = "none";
  document.getElementById("long-preview-" + i).style.display = "block";
}

function long_preview_hide(i) {
  document.getElementById("short-preview-" + i).style.display = "block";
  document.getElementById("long-preview-" + i).style.display = "none";
}

document.addEventListener('tool_usertours/stepRender', ({detail: {stepConfig}}) => {
  if (stepConfig.target !== '#exaport-portfolio-help') {
    return;
  }
  const disclosure = document.getElementById('exaport-portfolio-help');
  const explanation = document.getElementById('exaport-portfolio-help-text');
  if (!disclosure || !explanation) {
    return;
  }

  // Open the target before Moodle measures it and scrolls to the step.
  disclosure.open = true;

  // Administrator-authored steps can target the same disclosure and keep their own text.
  if (stepConfig.body?.trim() !== '<span class="exaport-portfolio-tour-stock"></span>') {
    return;
  }

  const viewportHeight = window.visualViewport?.height || window.innerHeight;
  // Leave room for Moodle's dialog and navigation alongside the highlighted explanation.
  if (disclosure.getBoundingClientRect().height + 200 > viewportHeight) {
    const description = document.createElement('div');
    description.className = 'exaport-portfolio-tour-scroll';
    description.tabIndex = 0;
    description.innerHTML = explanation.innerHTML;
    stepConfig.target = '#exaport-portfolio-help > summary';
    stepConfig.placement = 'top';
    stepConfig.body = description.outerHTML;
    return;
  }

  // The dialog describes the same explanation while Moodle manages focus and hides the surrounding page.
  const description = document.createElement('span');
  description.className = 'exaport-portfolio-tour-description sr-only visually-hidden';
  description.textContent = explanation.innerText;
  stepConfig.body = description.outerHTML;
});

jQueryExaport(function ($) {
  $(".excomdos_cont-type-mine .excomdos_tiletable.layout-folder .excomdos_tile:not(.excomdos_tile_fixed)").draggable({
    scroll: true, // Scroll when dragging.
    helper: "clone",
    start: function (event, ui) { // When dragging.
      // Set background of the current tile to white, background needed when dragging.
      ui.helper.css('background-color', '#fff');
      // Fix for Moodle 5.x: Bootstrap/flexbox CSS causes the clone to stretch to full
      // viewport height. Constrain it to the original element's size so it renders
      // correctly and drop targets are not obscured.
      ui.helper.css({
        'width': $(this).outerWidth() + 'px',
        'height': $(this).outerHeight() + 'px',
        'max-height': $(this).outerHeight() + 'px',
        'overflow': 'hidden',
        'z-index': 9999
      });
    }
  });

  $(".excomdos_cont-type-mine .excomdos_tiletable.layout-folder .excomdos_tile_category").droppable({
    activeClass: "ui-state-active",
    hoverClass: "ui-state-hover",
    tolerance: "pointer", // Fix for Moodle 5.x: use cursor position for drop detection instead of overlap
    drop: function (event, ui) {
      // Dropping a category or an item.
      var moveCat = ui.draggable.is('.excomdos_tile_category');

      $.ajax({
        url: M.cfg.wwwroot + '/blocks/exaport/' + (moveCat ? 'category.php' : 'item.php'),
        type: 'POST',
        data: {
          action: 'movetocategory',
          'id': ui.draggable[0].className.replace(/.*(^|\s)id-([0-9]+).*/, '$2'),
          'categoryid': this.className.replace(/.*(^|\s)id-([0-9]+).*/, '$2'),
          'courseid': document.location.href.replace(/.*([&?])courseid=([0-9]+).*/, '$2'),
          sesskey: M.cfg.sesskey
        },
        success: function (res) {
          ui.draggable.fadeOut();
        }
      });
    }
  });

  $('*[data-toggle="showmore"]').on('click', function (e) {
    e.preventDefault();
    var morecontent = $(this).attr('href');
    if ($(morecontent).length) {
      $(this).hide();
      $(morecontent).show(200);
    }
  });


});
