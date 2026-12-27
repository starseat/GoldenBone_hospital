export default class Bullet {
    /**
     * toggle ordered list
     */
    insertOrderedList(editable: HTMLElement): void;
    /**
     * toggle unordered list
     */
    insertUnorderedList(editable: HTMLElement): void;
    /**
     * indent
     */
    indent(editable: HTMLElement): void;
    /**
     * outdent
     */
    outdent(editable: HTMLElement): void;
    /**
     * toggle list
     *
     * @param {String} listName - OL or UL
     */
    toggleList(listName: string, editable?: HTMLElement): void;
    /**
     * @param {Node[]} paras
     * @param {String} listName
     * @return {Node[]}
     */
    wrapList(paras: Node[], listName?: string): Node[];
    /**
     * @method releaseList
     *
     * @param {Array[]} clustereds
     * @param {Boolean} isEscapseToBody
     * @return {Node[]}
     */
    releaseList(clustereds: Node[][], isEscapseToBody?: boolean): Node[];
    /**
     * @method appendToPrevious
     *
     * Appends list to previous list item, if
     * none exist it wraps the list in a new list item.
     *
     * @param {HTMLNode} ListItem
     * @return {HTMLNode}
     */
    appendToPrevious(node: Element): Node | Node[];
    /**
     * @method findList
     *
     * Finds an existing list in list item
     *
     * @param {HTMLNode} ListItem
     * @return {Array[]}
     */
    findList(node: Element | null): Element | null | undefined;
    /**
     * @method findNextSiblings
     *
     * Finds all list item siblings that follow it
     *
     * @param {HTMLNode} ListItem
     * @return {HTMLNode}
     */
    findNextSiblings(node: Node): Node[];
}
