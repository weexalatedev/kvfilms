#!/usr/bin/env python3
"""Extract the KV Films static clone into structured seed content.

Reads the page HTML strings in kvfilms/site-content/*.ts (the Webflow export the
Next.js app renders) and writes docs/seed-content.json: every repeating item
(services, projects, testimonials, team, news ...) and every single text,
image and link, grouped by the Section IDs used in docs/mapping-table.md.

Usage:  python3 scripts/audit/extract_clone.py
Needs:  Python 3.10+, beautifulsoup4
Re-runnable: output is overwritten, nothing else is touched.
"""
from __future__ import annotations

import json
import re
from pathlib import Path

from bs4 import BeautifulSoup, Comment, Tag

ROOT = Path(__file__).resolve().parents[2]
SRC = ROOT / "kvfilms" / "site-content"
OUT = ROOT / "docs" / "seed-content.json"


def load(name: str) -> dict[str, BeautifulSoup]:
    """Return every `export const x = "..."` HTML string in a content file, parsed."""
    text = (SRC / f"{name}.ts").read_text(encoding="utf-8")
    pages = {}
    for match in re.finditer(r'export const (\w+) = ("(?:[^"\\]|\\.)*");', text, re.S):
        soup = BeautifulSoup(json.loads(match.group(2)), "html.parser")
        for junk in soup(["style", "script"]):
            junk.decompose()
        pages[match.group(1)] = soup
    return pages


def clean(value: str | None) -> str:
    return " ".join((value or "").split())


def texts(node: Tag) -> list[str]:
    """Visible strings in document order, with the animated label repeats removed."""
    out: list[str] = []
    for s in node.find_all(string=True):
        if isinstance(s, Comment) or s.find_parent("svg"):
            continue
        t = clean(s)
        if t and (not out or out[-1] != t):
            out.append(t)
    return out


def first(node: Tag, selector: str) -> str:
    el = node.select_one(selector)
    return clean(el.get_text(" ")) if el else ""


def img(el: Tag | None) -> dict | None:
    if not el:
        return None
    return {"src": el.get("src", ""), "alt": clean(el.get("alt"))}


def imgs(node: Tag) -> list[dict]:
    return [img(i) for i in node.find_all("img")]


def video(node: Tag) -> str:
    v = node.find("video")
    if not v:
        return ""
    return v.get("src") or (v.find("source") or {}).get("src", "")


def links(node: Tag) -> list[dict]:
    seen, out = set(), []
    for a in node.find_all("a"):
        key = (a.get("href"), clean(a.get_text(" ")))
        if key not in seen:
            seen.add(key)
            out.append({"href": a.get("href", ""), "text": texts(a)[0] if texts(a) else ""})
    return out


def main() -> None:
    home = load("home")["html"]
    work = load("work")["html"]
    why = load("why")["html"]
    news = load("news")["html"]
    contact = load("contact")["html"]
    chrome = load("chrome")

    seed: dict = {"_source": "kvfilms/site-content/*.ts", "_generator": "scripts/audit/extract_clone.py"}

    # ---------- Global ----------
    nav = chrome["nav"]
    seed["GL-01 Header"] = {
        "skip_link": first(nav, ".nav_skip_text"),
        "menu_desktop": [clean(x.get_text()) for x in nav.select(".nav_menu_link_label")],
        "menu_mobile": [clean(x.get_text()) for x in nav.select(".nav_mobile_link_label")],
        "marquee_text": first(nav, ".nav_marquee_label"),
        "links": links(nav),
        "logo_images": imgs(nav),
    }
    foot = chrome["footer"]
    form = foot.find("form")
    seed["GL-05 Footer"] = {
        "texts": texts(foot),
        "links": links(foot),
        "newsletter_form": {
            "action": form.get("action") if form else "",
            "fields": [
                {"name": i.get("name"), "type": i.get("type"), "placeholder": i.get("placeholder")}
                for i in (form.find_all(["input", "textarea"]) if form else [])
            ],
        },
    }
    seed["GL-03 Loading screen"] = {"logo_items": len(home.select(".loading_logo_item"))}

    # ---------- Home ----------
    hero = home.select_one(".home-hero_wrap")
    seed["HOME-01 Hero"] = {
        "heading": first(hero, "h1"),
        "button": links(hero)[0] if links(hero) else None,
        "background_video": video(hero),
        "wordmark": imgs(hero),
    }
    svc = home.select_one(".home-services_wrap")
    seed["HOME-02 Services"] = {
        "heading": first(svc, "h2"),
        "intro_strong": first(svc, "strong"),
        "intro_text": next((t for t in texts(svc) if t.startswith("To us")), ""),
        "cards": [
            {
                "title": first(card, ".home-services_cards_toggle_heading"),
                "text": first(card, ".home-service_content_label"),
                "items": [clean(h.get_text()) for h in card.select("h4") if "home-services_cards_toggle_heading" not in (h.get("class") or [])],
                "image": img(card.find("img")),
            }
            for card in svc.select(".home-services_cards_item")
        ],
    }
    fw = home.select_one(".featured-work_wrap")
    seed["HOME-03 Featured work"] = {
        "heading": first(fw, "h2"),
        "subheading": first(fw, "h3"),
        "eyebrow": texts(fw)[2] if len(texts(fw)) > 2 else "",
        "cards": [
            {"title": first(c, ".featured-work_card_heading"), "texts": texts(c), "image": img(c.find("img")), "video": video(c)}
            for c in fw.select(".featured-work_card")
        ],
        "button": links(fw)[-1],
    }
    pil = home.select_one(".home-pilars_wrap")
    seed["HOME-05 Pillars"] = {
        "heading": first(pil, "h2"),
        "subheading": texts(pil)[1],
        "cards": [
            {"title": first(c, ".home-pilars_card_heading"), "text": first(c, ".home-pilars_card_subheading")}
            for c in pil.select(".home-pilars_card")
        ],
        "button": links(pil)[0],
    }
    gal = home.select_one(".home-gallery_wrap")
    seed["HOME-06 Gallery"] = {"heading": first(gal, "h2"), "images": imgs(gal)}
    hn = home.select_one(".home-news_wrap")
    seed["HOME-07 News"] = {
        "heading": first(hn, "h2"),
        "button": links(hn)[0],
        "cards": [{"texts": texts(c), "image": img(c.find("img"))} for c in hn.select(".home-news_card")],
    }
    tst = home.select_one(".testimonial_wrap")
    seed["HOME-08 Testimonials"] = {
        "heading": first(tst, "h2"),
        "items": [
            {
                "label": first(c, ".testimonial_card_name"),
                "quote": first(c, ".testimonial_card_quote"),
                "author": [t for t in texts(c.select_one(".testimonial_card_author") or c) if t != "-"],
            }
            for c in tst.select(".testimonial_card")
            if c.select_one(".testimonial_card_quote")
        ],
    }
    cta = home.select_one(".home-cta_wrap")
    seed["HOME-09 CTA"] = {"heading": first(cta, "h3"), "button": links(cta)[0], "stickers": imgs(cta)}

    # ---------- Work ----------
    wh = work.select_one(".work-hero_wrap")
    seed["WORK-01 Hero"] = {
        "items": [clean(h.get_text()) for h in wh.select("h1")],
        "videos": [v.get("src") or (v.find("source") or {}).get("src", "") for v in wh.find_all("video")],
    }
    wl = work.select_one(".work-list_wrap")
    seed["WORK-02 List"] = {
        "heading": first(wl, "h2"),
        "view_buttons": [clean(b.get_text()) for b in wl.select("button")],
        "index_items": [
            {"title": first(i, "h3"), "texts": texts(i), "image": img(i.find("img")), "video": video(i)}
            for i in wl.select(".work-list_cms-index_item")
        ],
        "grid_items": [{"texts": texts(i), "image": img(i.find("img"))} for i in wl.select(".work-list_cms-grid_item")],
    }
    wc = work.select_one(".work-cta_wrap")
    seed["WORK-03 CTA"] = {"texts": texts(wc), "button": links(wc)[0], "image": imgs(wc)}

    # ---------- Who We Are ----------
    ah = why.select_one(".about-hero_wrap")
    seed["WHY-01 Hero"] = {"heading": first(ah, "h1"), "text": first(ah, ".about-hero_paragraph"), "trail_images": imgs(ah)}
    st = why.select_one(".about-statement_wrap")
    seed["WHY-02 Statement"] = {"lines": texts(st), "image": imgs(st)}
    seed["WHY-03 Gallery"] = {"images": imgs(why.select_one(".about-gallery_wrap"))}
    rs = why.select_one(".kv-reasons_wrap")
    seed["WHY-04 Reasons"] = {
        "heading": first(rs, "h1"),
        "subheading": first(rs, ".home-pilars_subheading"),
        "cards": [
            {"number": first(c, ".home-pilars_card_heading"), "title": first(c, "strong"), "text": first(c, ".home-pilars_card_subheading").replace(first(c, "strong"), "", 1).strip()}
            for c in rs.select(".home-pilars_card")
        ],
    }
    cr = why.select_one(".creative_wrap")
    seed["WHY-06 Philosophy scroll"] = {
        "panels": [
            {"panel": [c for c in p.get("class") if c.startswith("is-panel")][0], "texts": texts(p), "images": imgs(p), "video": video(p)}
            for p in cr.select("[class*=is-panel-]")
        ],
        "button": links(cr)[0] if links(cr) else None,
    }

    # ---------- News ----------
    seed["NEWS-01 Hero"] = {"heading": texts(news.select_one(".blog-hero_wrap"))}
    seed["NEWS-02 List"] = {
        "items": [{"texts": texts(c), "images": imgs(c)} for c in news.select(".news_card")]
    }

    # ---------- Contact ----------
    ch = contact.select_one(".contact-hero_wrap")
    seed["CON-01 Hero"] = {"texts": texts(ch), "links": links(ch)}
    cf = contact.select_one(".contact-form_wrap")
    seed["CON-02 Directory"] = {
        "people": [
            {"role": first(p, "h2"), "texts": texts(p), "image": img(p.find("img")), "links": links(p)}
            for p in cf.select("[data-follower-item]")
        ],
        "emails_in_order": [a["href"] for a in links(cf) if a["href"].startswith("mailto:") or a["href"] == "#"],
        "social": [l for l in links(cf) if l["href"].startswith("http")],
    }
    seed["CON-03 Marquee"] = {"images": imgs(contact.select_one(".contact-marquee_wrap"))}

    OUT.write_text(json.dumps(seed, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print(f"wrote {OUT.relative_to(ROOT)} ({len(seed) - 2} sections)")


if __name__ == "__main__":
    main()
