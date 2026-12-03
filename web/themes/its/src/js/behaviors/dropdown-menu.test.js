import { beforeEach, describe, expect, it } from 'vitest';
import './dropdown-menu.js';

describe('dropdownBehavior', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <ul class="menu">
        <li class="parent-a">
          <a href="/support">Support</a>
          <ul class="sub-menu">
            <li class="child-a">
              <a href="/support/help">Help</a>
              <ul class="sub-menu">
                <li class="grandchild-a"><a href="/support/help/faq">FAQ</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li class="parent-b">
          <a href="/about">About</a>
          <ul class="sub-menu">
            <li class="child-b"><a href="/about/team">Team</a></li>
          </ul>
        </li>
        <li class="leaf">
          <a href="/contact">Contact</a>
        </li>
      </ul>
    `;
    Drupal.behaviors.dropdownBehavior.attach(document, {});
  });

  it('opens a sub-menu on item click and prevents parent navigation', () => {
    const item = document.querySelector('.parent-a');
    const link = item.querySelector(':scope > a');
    const event = new MouseEvent('click', { bubbles: true, cancelable: true });
    link.dispatchEvent(event);

    expect(event.defaultPrevented).toBe(true);
    expect(item.classList.contains('dropdown-active')).toBe(true);
    expect(item.querySelector(':scope > .sub-menu').classList.contains('visible')).toBe(true);
  });

  it('closes open sub-menus on document click', () => {
    const item = document.querySelector('.parent-a');
    item.click();
    document.body.click();
    expect(item.classList.contains('dropdown-active')).toBe(false);
    expect(item.querySelector(':scope > .sub-menu').classList.contains('visible')).toBe(false);
  });

  it('toggles the same item closed on a second click', () => {
    const item = document.querySelector('.parent-a');
    item.click();
    item.click();
    expect(item.classList.contains('dropdown-active')).toBe(false);
    expect(item.querySelector(':scope > .sub-menu').classList.contains('visible')).toBe(false);
  });

  it('closes the other open top-level item when opening a sibling', () => {
    const itemA = document.querySelector('.parent-a');
    const itemB = document.querySelector('.parent-b');
    itemA.click();
    itemB.click();

    expect(itemA.classList.contains('dropdown-active')).toBe(false);
    expect(itemA.querySelector(':scope > .sub-menu').classList.contains('visible')).toBe(false);
    expect(itemB.classList.contains('dropdown-active')).toBe(true);
    expect(itemB.querySelector(':scope > .sub-menu').classList.contains('visible')).toBe(true);
  });

  it('toggles only the direct child sub-menu for nested items', () => {
    const parent = document.querySelector('.parent-a');
    const child = document.querySelector('.child-a');
    const nested = child.querySelector(':scope > .sub-menu');

    parent.click();
    expect(parent.classList.contains('dropdown-active')).toBe(true);
    expect(parent.querySelector(':scope > .sub-menu').classList.contains('visible')).toBe(true);
    expect(nested.classList.contains('visible')).toBe(false);

    child.click();
    expect(parent.classList.contains('dropdown-active')).toBe(true);
    expect(child.classList.contains('dropdown-active')).toBe(true);
    expect(nested.classList.contains('visible')).toBe(true);
  });

  it('does not bind toggle handlers on leaf items without a sub-menu', () => {
    const leaf = document.querySelector('.leaf');
    leaf.click();
    expect(leaf.classList.contains('dropdown-active')).toBe(false);
  });

  it('keeps the document close handler after detaching an AJAX fragment', () => {
    const item = document.querySelector('.parent-a');
    const fragment = document.createElement('div');
    fragment.innerHTML = '<div class="ajax-replaced">gone</div>';

    Drupal.behaviors.dropdownBehavior.detach(fragment, {}, 'unload');
    item.click();
    expect(item.classList.contains('dropdown-active')).toBe(true);

    document.body.click();
    expect(item.classList.contains('dropdown-active')).toBe(false);
  });
});
