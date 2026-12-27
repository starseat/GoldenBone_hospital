/** Whether to remove an element for another reason, given its start tag */
type IsForbidden = (name: string, src: string | undefined, tag: string) => boolean;
/**
 * Remove only what runs a script from HTML, unlike sanitize(), which keeps only
 * what is known to be harmless.
 *
 * The result is parsed again in places that are not known here: in a form, by
 * undo, or on another page. There the same tags can end up in other elements, and
 * text can become tags. So this checks all that could be a tag, not only what is
 * one here.
 *
 * @return the same markup if it is harmless, or else what is left of it, written
 *   by the browser
 */
export default function disarm(markup: string, isForbidden: IsForbidden, depth?: number): string;
export {};
