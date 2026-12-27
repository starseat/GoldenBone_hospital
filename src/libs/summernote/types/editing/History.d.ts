import type Context from '../Context';
import type { Bookmark } from '../core/range';
interface Snapshot {
    contents: string;
    bookmark: Bookmark;
}
export default class History {
    stack: Snapshot[];
    stackOffset: number;
    context: Context;
    $editable: JQuery;
    editable: HTMLElement;
    constructor(context: Context);
    makeSnapshot(): Snapshot;
    applySnapshot(snapshot: Snapshot): void;
    /**
    * @method rewind
    * Rewinds the history stack back to the first snapshot taken.
    * Leaves the stack intact, so that "Redo" can still be used.
    */
    rewind(): void;
    /**
    *  @method commit
    *  Resets history stack, but keeps current editor's content.
    */
    commit(): void;
    /**
    * @method reset
    * Resets the history stack completely; reverting to an empty editor.
    */
    reset(): void;
    /**
     * undo
     */
    undo(): void;
    /**
     * redo
     */
    redo(): void;
    /**
     * Create a snapshot if the contents are not yet recorded
     */
    recordChanges(): void;
    /**
     * Record the result of a command. If it changed nothing, update the last
     * record instead of adding a step that undoes nothing.
     */
    recordCommand(): void;
    isRecorded(): boolean;
    /**
     * recorded undo
     */
    recordUndo(): void;
}
export {};
