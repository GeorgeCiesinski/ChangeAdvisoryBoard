import { beforeEach, describe, expect, it } from 'vitest';
import './filters-form.js';

describe('filterBehavior', () => {
  beforeEach(() => {
    sessionStorage.clear();
    document.body.innerHTML = `
      <form>
        <button type="button" class="expand-filters" aria-pressed="false">Filters</button>
        <div class="filters">
          <input type="text" name="title" value="" />
        </div>
      </form>
      <form>
        <div class="filters other-filters"></div>
      </form>
    `;
    Drupal.behaviors.filterBehavior.attach(document, {});
  });

  it('toggles active, aria-pressed, and nearest .filters.visible', () => {
    const button = document.querySelector('.expand-filters');
    const filters = document.querySelector('form .filters:not(.other-filters)');
    const otherFilters = document.querySelector('.other-filters');

    button.click();
    expect(button.classList.contains('active')).toBe(true);
    expect(button.getAttribute('aria-pressed')).toBe('true');
    expect(filters.classList.contains('visible')).toBe(true);
    expect(otherFilters.classList.contains('visible')).toBe(false);
    expect(sessionStorage.getItem('its.filtersExpanded')).toBe('1');

    button.click();
    expect(button.classList.contains('active')).toBe(false);
    expect(button.getAttribute('aria-pressed')).toBe('false');
    expect(filters.classList.contains('visible')).toBe(false);
    expect(sessionStorage.getItem('its.filtersExpanded')).toBe('0');
  });

  it('restores expanded state from sessionStorage after re-attach', () => {
    sessionStorage.setItem('its.filtersExpanded', '1');
    document.body.innerHTML = `
      <form>
        <button type="button" class="expand-filters" aria-pressed="false">Filters</button>
        <div class="filters"></div>
      </form>
    `;
    Drupal.behaviors.filterBehavior.attach(document, {});

    const button = document.querySelector('.expand-filters');
    const filters = document.querySelector('.filters');
    expect(button.classList.contains('active')).toBe(true);
    expect(button.getAttribute('aria-pressed')).toBe('true');
    expect(filters.classList.contains('visible')).toBe(true);
  });

  it('opens the panel when a filter already has a value', () => {
    document.body.innerHTML = `
      <form>
        <button type="button" class="expand-filters" aria-pressed="false">Filters</button>
        <div class="filters">
          <input type="text" name="title" value="CAB" />
        </div>
      </form>
    `;
    Drupal.behaviors.filterBehavior.attach(document, {});

    const button = document.querySelector('.expand-filters');
    expect(button.getAttribute('aria-pressed')).toBe('true');
    expect(document.querySelector('.filters').classList.contains('visible')).toBe(true);
  });
});
