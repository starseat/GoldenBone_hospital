import type { WrappedRange } from '../core/range';
import type { Settings } from '../types';
/**
 *
 * @class editing.Table
 *
 * Table
 *
 */
export default class Table {
    /**
     * handle tab key
     *
     * @param {WrappedRange} rng
     * @param {Boolean} isShift
     */
    tab(rng: WrappedRange, isShift?: boolean): void;
    /**
     * Add a new row
     *
     * @param {WrappedRange} rng
     * @param {String} position (top/bottom)
     * @return {Node}
     */
    addRow(rng: WrappedRange, position?: string): void;
    /**
     * Add a new col
     *
     * @param {WrappedRange} rng
     * @param {String} position (left/right)
     * @return {Node}
     */
    addCol(rng: WrappedRange, position?: string): void;
    /**
     * Delete current row
     *
     * @param {WrappedRange} rng
     * @return {Node}
     */
    deleteRow(rng: WrappedRange): void;
    /**
     * Delete current col
     *
     * @param {WrappedRange} rng
     * @return {Node}
     */
    deleteCol(rng: WrappedRange): void;
    /**
     * create empty table element
     *
     * @param {Number} rowCount
     * @param {Number} colCount
     * @return {Node}
     */
    createTable(colCount: number, rowCount: number, options?: Partial<Pick<Settings, 'tableClassName'>>): HTMLElement;
    /**
     * Delete current table
     *
     * @param {WrappedRange} rng
     * @return {Node}
     */
    deleteTable(rng: WrappedRange): void;
}
