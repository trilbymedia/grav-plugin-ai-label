# v1.0.1
## 12/31/2026

1. [](#bugfix)
    * Labels are drawn again on Grav 2.2.13 and later, which takes watermark images only from media folders [#1](https://github.com/trilbymedia/grav-plugin-ai-label/issues/1). Thanks [@alexadams6ix](https://github.com/alexadams6ix)

# v1.0.0
## 10/13/2026

1. [](#new)
    * Initial release
    * Flag an image as AI generated or AI altered with `ai_status` in its metadata file
    * Adds an AI content dropdown to the Admin2 media metadata editor
    * New `ai_label` Twig filter that stamps a visible label on flagged images, chainable with other image actions
    * New `ai_label_text` Twig filter for captions and badges
    * New `auto_stamp` setting that labels every flagged image, including images in page Markdown and every srcset size, on Grav 2.2.8 or later
    * Settings for the wording per status, position, size, colors, background opacity, padding, margin, corner radius, icon and font
    * English and German translations
