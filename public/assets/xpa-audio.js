'use strict';

// Keep language tracks independently selectable without overlapping narration.
document.querySelectorAll('audio').forEach((selected) => {
    selected.addEventListener('play', () => {
        document.querySelectorAll('audio').forEach((other) => {
            if (other !== selected) other.pause();
        });
    });
});
