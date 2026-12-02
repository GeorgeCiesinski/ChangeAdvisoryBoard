import { beforeEach, describe, expect, it } from 'vitest';
import './filters-form.js';

describe('filterBehavior', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <form>
        <button type="button" id="expand-filters" aria-pressed="false">Filters</button>
        <div class="filters"></div>
      </form>
      <form>
        <div class="filters other-filters"></div>
      </form>
    `;
    Drupal.behaviors.filterBehavior.attach(document, {});
  });

  it('toggles active, aria-pressed, and nearest .filters.visible', () => {
    const button = document.querySelector('#expand-filters');
    const filters = document.querySelector('form .filters:not(.other-filters)');
    const otherFilters = document.querySelector('.other-filters');

    button.click();
    expect(button.classList.contains('active')).toBe(true);
    expect(button.getAttribute('aria-pressed')).toBe('true');
    expect(filters.classList.contains('visible')).toBe(true);
    expect(otherFilters.classList.contains('visible')).toBe(false);

    button.click();
    expect(button.classList.contains('active')).toBe(false);
    expect(button.getAttribute('aria-pressed')).toBe('false');
    expect(filters.classList.contains('visible')).toBe(false);
  });
});
