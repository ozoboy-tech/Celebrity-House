"""Generate grayscale depth textures for the Solar House hero on CPU.

PowerShell, from the project root:
    py -3.13 -m venv "$env:LOCALAPPDATA/SolarHouseDepth/.venv"
    $depthPython = "$env:LOCALAPPDATA/SolarHouseDepth/.venv/Scripts/python.exe"
    & $depthPython -m pip install --index-url https://download.pytorch.org/whl/cpu torch==2.8.0 torchvision==0.23.0
    & $depthPython -m pip install transformers==4.57.6
    & $depthPython solar-house/tools/generate_depth.py
"""

from argparse import ArgumentParser
from pathlib import Path

import numpy as np
from PIL import Image, ImageFilter, ImageOps
from transformers import pipeline


MODEL = "depth-anything/Depth-Anything-V2-Small-hf"
HERO = Path(__file__).resolve().parents[2] / "assets" / "hero"


def generate(estimator, source: Path, destination: Path, max_width: int) -> None:
    with Image.open(source) as original:
        image = ImageOps.exif_transpose(original).convert("RGB")

    # The relative-depth checkpoint returns higher values for closer surfaces.
    prediction = estimator(image)["predicted_depth"]
    depth = prediction.detach().cpu().float().numpy().squeeze()
    if depth.ndim != 2 or not np.isfinite(depth).all():
        raise ValueError(f"La prédiction est invalide pour {source}.")
    low, high = np.percentile(depth, [1, 99])
    if low >= high:
        raise ValueError(f"La prédiction ne contient pas assez de contraste pour {source}.")

    width = min(image.width, max_width)
    height = round(image.height * width / image.width)
    values = np.clip((depth - low) / (high - low), 0, 1)
    texture = Image.fromarray(values.astype(np.float32)).resize((width, height), Image.Resampling.BICUBIC)
    grayscale = Image.fromarray(np.rint(np.clip(np.asarray(texture), 0, 1) * 255).astype(np.uint8))
    destination.parent.mkdir(parents=True, exist_ok=True)
    grayscale.filter(ImageFilter.GaussianBlur(radius=0.75)).save(destination, format="PNG", optimize=True)
    print(f"{destination} ({width} × {height}, {destination.stat().st_size:,} octets)")


def main() -> None:
    parser = ArgumentParser(description=__doc__.splitlines()[0])
    parser.add_argument("source", nargs="?", type=Path)
    parser.add_argument("destination", nargs="?", type=Path)
    args = parser.parse_args()
    if (args.source is None) != (args.destination is None):
        parser.error("Indiquer à la fois une image source et une sortie PNG.")

    estimator = pipeline("depth-estimation", model=MODEL, device=-1, use_fast=False)
    if args.source is not None:
        generate(estimator, args.source, args.destination, max_width=1024)
    else:
        generate(estimator, HERO / "source" / "solar-house-desktop.png", HERO / "hero-solar-depth.png", 1024)
        generate(estimator, HERO / "source" / "solar-house-mobile.png", HERO / "hero-solar-depth-mobile.png", 720)


if __name__ == "__main__":
    main()
