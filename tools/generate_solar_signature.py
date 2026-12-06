"""Build the footer SVG with Python 3 and FontTools: python tools/generate_solar_signature.py."""

from math import ceil, floor
from pathlib import Path

from fontTools.pens.boundsPen import BoundsPen
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.ttLib import TTFont


def kerning(font, first, second):
    if 'GPOS' not in font:
        return 0
    positioning = font['GPOS'].table
    lookups = positioning.LookupList.Lookup
    adjustment = 0

    for feature in positioning.FeatureList.FeatureRecord:
        if feature.FeatureTag != 'kern':
            continue
        for index in feature.Feature.LookupListIndex:
            lookup = lookups[index]
            if lookup.LookupType != 2:
                continue
            for pair in lookup.SubTable:
                if first not in pair.Coverage.glyphs:
                    continue
                if pair.Format == 1:
                    group = pair.PairSet[pair.Coverage.glyphs.index(first)]
                    match = next((record for record in group.PairValueRecord if record.SecondGlyph == second), None)
                    if match is None:
                        continue
                else:
                    row = pair.ClassDef1.classDefs.get(first, 0)
                    column = pair.ClassDef2.classDefs.get(second, 0)
                    match = pair.Class1Record[row].Class2Record[column]
                adjustment += getattr(match.Value1, 'XAdvance', 0)
                break
    return adjustment


def main():
    directory = Path(__file__).resolve().parent
    with TTFont(directory / 'fonts' / 'PinyonScript-Regular.ttf') as font:
        glyphs = font.getGlyphSet()
        cmap = font.getBestCmap()
        bounds = BoundsPen(glyphs)
        paths = []
        x = 0
        previous = None

        for letter in 'Solar House':
            glyph = cmap[ord(letter)]
            if previous is not None:
                x += kerning(font, previous, glyph)
            placement = (1, 0, 0, -1, x, 0)
            path = SVGPathPen(glyphs)
            glyphs[glyph].draw(TransformPen(path, placement))
            glyphs[glyph].draw(TransformPen(bounds, placement))
            if path.getCommands():
                paths.append(f'  <path d="{path.getCommands()}"/>')
            x += glyphs[glyph].width
            previous = glyph

    left, top, right, bottom = bounds.bounds
    x = floor(left) - 30
    y = floor(top) - 30
    width = ceil(right) + 30 - x
    height = ceil(bottom) + 30 - y
    svg = [
        '<!-- Generated from Pinyon Script, SIL OFL 1.1 (tools/fonts/PinyonScript-OFL.txt). -->',
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{x} {y} {width} {height}" '
        f'width="{width}" height="{height}" fill="#fff" aria-hidden="true">',
        *paths,
        '</svg>',
    ]
    output = directory.parent / 'assets' / 'images' / 'solar-signature.svg'
    output.write_text('\n'.join(svg) + '\n', encoding='utf-8', newline='\n')


if __name__ == '__main__':
    main()
