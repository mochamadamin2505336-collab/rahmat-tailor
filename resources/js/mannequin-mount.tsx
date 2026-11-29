import React from 'react';
import { createRoot } from 'react-dom/client';
import { ProductMannequinGallery } from '@/components/ui/product-rail-gallery';
import type { RailGarment } from '@/components/ui/product-rail-gallery';

const rootElement = document.getElementById('mannequin-gallery-root');

if (rootElement) {
    let items: RailGarment[] = [];
    const rawData = rootElement.getAttribute('data-items');

    if (rawData) {
        try {
            const parsed = JSON.parse(rawData);
            if (Array.isArray(parsed)) {
                items = parsed;
            }
        } catch (e) {
            console.error('Gagal membaca data galeri dari database:', e);
        }
    }

    const root = createRoot(rootElement);
    if (items.length > 0) {
        root.render(
            <React.StrictMode>
                <ProductMannequinGallery
                    items={items}
                    caption="Arahkan kursor atau geser busana untuk melihat dari berbagai sudut. Klik untuk inspeksi detail 360°."
                    autoplay={false}
                />
            </React.StrictMode>
        );
    } else {
        root.render(
            <div className="py-16 text-center text-sm text-gray-500">
                Belum ada koleksi foto galeri yang diunggah.
            </div>
        );
    }
}
