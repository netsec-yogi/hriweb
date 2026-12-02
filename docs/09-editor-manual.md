# 9. Content editor manual

## Editing a page
Admin → **Pages** → choose the page (search by title or address).
* **Title**: becomes the page heading and the browser tab text.
* **URL path**: keep the existing address (e.g. `/about/history/`). Changing it breaks links unless a redirect is added.
* **Summary**: one or two sentences, shown in search results and when shared.
* **Sections**: the page body, built from blocks:

| Block | Use for |
|---|---|
| Rich text | Ordinary text: headings, lists, links, tables |
| Notice / call-out | Deadlines, important announcements (choose a tone) |
| Card grid | Research areas, programmes, quick links |
| Link list | Lists of forms, circulars, external resources |
| Image / Gallery | Photographs; **always write alternative text** describing the image |
| Figures | Key numbers |
| Quotation / equation | A highlighted quotation or formula |
| Latest news / Upcoming talks / Conferences / People listing / Document list | Fill themselves in automatically; you choose only the options |

Use ↑ ↓ to reorder blocks, *Visible* to hide one temporarily and *Remove* to delete it.
Scripts, embedded code and colours/fonts pasted from Word are removed automatically when you save.

## Getting it published
1. **Save**. The page stays a *Draft*, invisible to the public. Use **Preview** to see it.
2. **Submit for review** (add a note for the reviewer).
3. A reviewer **starts review** and then **approves** it or **returns it to the author** with a comment.
4. A content manager **publishes** it. To schedule publication, set *Scheduled publication* before publishing; the page appears automatically at that time.

You cannot approve your own work. Every step is recorded in *Review history*.

## Undoing a mistake
*Versions* lists every saved and published version. **Restore** turns an old version into a new draft; publish it again to make it live.

## News, seminars, events, tenders
Same workflow. For seminars, fill in date, time, speaker and affiliation; they appear automatically on the homepage,
in `/seminars/` and in the discipline pages. Past talks move to "Past" by themselves.

## Images (Media Library)
Every image on the website lives in the **Media library** (left menu). You never type an image address.

* **Adding an image to content.** Each image field (profile photograph, news featured image, banner, poster,
  section image) has the buttons *Upload new image*, *Select from Media Library*, *Replace…*, *Preview*,
  *Edit image details* and *Remove*. In text boxes, use **Insert image…** above the editor.
* **Alternative text is required.** Describe what the picture shows for people who cannot see it
  (“Prof. A. Sen receiving the medal from the Director”, not “image1”). Tick **Decorative only** for
  pictures that carry no information (background textures, ornamental lines). Images without alt text
  are flagged red and cannot be placed on a public page.
* **Caption and credit.** The caption and the copyright/photographer credit you enter in the library are
  shown under the image wherever it appears; a page can override the caption for itself.
* **Crop, rotate, focal point.** Open the image in the library. Drag to crop (choose a ratio such as 4:5 for
  portraits or 16:9 for banners), *Rotate 90°*, or switch to *Focal point* and click the subject's face so it
  stays in view when a layout crops the picture. The original is kept: you can re-crop any time.
* **Replacing a photo everywhere.** Library → image → *Replace file*. Every page, profile and post that uses
  it shows the new picture at once.
* **Galleries.** *Galleries* in the menu: add many images at once (*Upload images* or *Add from Media
  Library*), reorder with ↑/↓, add captions, then submit for review like any page. Published galleries
  appear at `/gallery/`.
* **Deleting.** An image that is in use cannot be deleted; *Where this image is used* lists each page/profile
  with a link so you can change it first.
* Files: JPEG, PNG, WebP or GIF up to 15 MB. SVG is not accepted. Large photos are fine; the website makes
  small, fast versions automatically and removes hidden location (GPS) data.

## Documents (PDFs)
Admin → Documents → Upload. Give a clear title and a category (e.g. `circulars`); a *Document list* block with that
category shows all of them. Prefer text-based, tagged PDFs: scanned images cannot be read by screen readers.

## Writing for the web
* One idea per paragraph; use headings (Heading 2, then Heading 3) in order.
* Link text should say where it goes ("Admission notice 2026 (PDF)"), never "click here".
* Dates as "12 March 2026".
* Update the Hindi page (`…/hi/`) when you change the English one.
