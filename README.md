# Divi Lightbox for Jetpack Tiled Galleries - WordPress Plugin #

**Author URI:** https://www.saskialund.de

**Contributors:** Jyria

**Donate link:** https://www.saskialund.de/donate/

**Tags:** divi, tiled gallery, lightbox, jetpack

**Requires at least:** 4.6

**Tested up to:** 7.1.5

**Requires PHP:** 7.0

**Stable tag:** 1.1.3

**License:** GPLv2 or later

**License URI:** http://www.gnu.org/licenses/gpl-2.0.html

Adds Divi's native lightbox effect to Jetpack Tiled galleries and images placed via "Add media". Requires an activated Divi theme.

## Description

Open a tiled gallery in Divi's lightbox and browse its images with the arrow keys, the on-screen arrows or a horizontal swipe. Press Escape to return to the image link. A second gallery on the same page has its own image list and counter.

## Installation

1. Activate Divi. The page needs Divi's Magnific Popup script and styles.
2. In Plugins > Add New Plugin, upload the ZIP and activate the plugin. For an update, replace the existing version. Keep the folder `slitweb-divi-lightbox-for-jetpack`.
3. For tiled galleries, enable Jetpack's Tiled Galleries module. Use a classic gallery shortcode with `type="rectangular"` and `link="file"`. Follow Jetpack's image service requirements on connected sites.
4. For a single image, use Add Media and link the image to its media file.

## Frequently Asked Questions

### Why does a click open the file directly?

Check that Divi loads Magnific Popup on this page. Without Divi or its popup script the links retain their normal behavior. Without Jetpack, standard WordPress gallery links also keep their normal behavior. A separately linked image can still use Divi's lightbox.

### Can I use two galleries on one page?

Yes. Each tiled gallery has its own navigation. A separate linked image opens on its own. Avoid running two lightboxes on the same links. Surbma Divi Lightbox is a known conflict.

### Which setup was checked?

Local tests used WordPress 7.1.5, PHP 8.4.29, Divi 4.26.0 and Jetpack 16.5.3 with classic tiled galleries in offline mode. They did not cover Divi 5, Jetpack Carousel, block galleries or connected image services.

For help, visit the [support forum](https://wordpress.org/support/plugin/slitweb-divi-lightbox-for-jetpack/).

## Changelog

### 1.1.3

* Keep each Jetpack tiled gallery separate, even when a page contains several rows, galleries and a linked image.
* Preserve keyboard focus when tabbing in either direction and return focus to the opening link on close.
* Handle horizontal swipes consistently after reopening a gallery, with or without jQuery Mobile.
* Leave standard gallery links alone when Jetpack is inactive. Keep file links usable when Divi or Magnific Popup is missing.

**1.1.2**
* Release Date: August 14th, 2024
* Compatibility with latest Jetpack, Divi and WordPress 6.6.x
* readme.txt updated
* Versioning
* Improvement: Honoring new repository guidelines regarding length of description

**1.1.0**
* Release Date: November 22, 2023
* Compatibility with latest Jetpack, Divi and WordPress 6.4.x
* readme.txt updated
* Versioning

**1.0.10**
* Release Date: July 10, 2020
* Compatibility with latest Jetpack 8.7.x and Divi 4.5.x
* readme.txt updated
* Versioning
