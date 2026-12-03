import { beforeEach, describe, expect, it } from 'vitest';
import './datetime-override.js';

describe('datetimeLocalOverride', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <input name="field_date_and_time_value[min]" type="date" value="2024-05-01 10:00:00" />
      <input name="field_date_and_time_value[max]" type="date" value="2024-05-02" />
      <input name="other" type="date" value="2024-05-03" />
    `;
    Drupal.behaviors.datetimeLocalOverride.attach(document, {});
  });

  it('sets matching min/max inputs to datetime-local', () => {
    expect(document.querySelector('[name="field_date_and_time_value[min]"]').type).toBe(
      'datetime-local',
    );
    expect(document.querySelector('[name="field_date_and_time_value[max]"]').type).toBe(
      'datetime-local',
    );
    expect(document.querySelector('[name="other"]').type).toBe('date');
  });

  it('normalizes existing values so the browser keeps them', () => {
    expect(document.querySelector('[name="field_date_and_time_value[min]"]').value).toBe(
      '2024-05-01T10:00',
    );
    expect(document.querySelector('[name="field_date_and_time_value[max]"]').value).toBe(
      '2024-05-02T00:00',
    );
  });

  it('clears unparseable values instead of leaving invalid ones', () => {
    document.body.innerHTML = `
      <input name="field_date_and_time_value[min]" type="text" value="not-a-date" />
    `;
    Drupal.behaviors.datetimeLocalOverride.attach(document, {});
    expect(document.querySelector('[name="field_date_and_time_value[min]"]').value).toBe('');
    expect(document.querySelector('[name="field_date_and_time_value[min]"]').type).toBe(
      'datetime-local',
    );
  });
});
