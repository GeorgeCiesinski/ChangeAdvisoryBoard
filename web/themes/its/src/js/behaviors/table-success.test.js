import { beforeEach, describe, expect, it } from 'vitest';
import './table-success.js';

describe('tableSuccessBehavior', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <table>
        <tr>
          <td class="views-field-field-success">Pending</td>
          <td class="views-field-field-success">Unsuccessful</td>
          <td class="views-field-field-success">Partially Successful</td>
          <td class="views-field-field-success">Fully Successful</td>
          <td class="views-field-field-success">Unknown</td>
        </tr>
      </table>
    `;
    Drupal.behaviors.tableSuccessBehavior.attach(document, {});
  });

  it('maps known success labels to CSS classes', () => {
    const cells = document.querySelectorAll('.views-field-field-success');
    expect(cells[0].classList.contains('success-pending')).toBe(true);
    expect(cells[1].classList.contains('success-unsuccessful')).toBe(true);
    expect(cells[2].classList.contains('success-partial')).toBe(true);
    expect(cells[3].classList.contains('success-successful')).toBe(true);
    expect(cells[4].className).toBe('views-field-field-success');
  });
});
