import { defineStore } from 'pinia';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: JSON.parse(localStorage.getItem('cart_items')) || [],
    }),
    getters: {
        totalItems: (state) => state.items.reduce((sum, item) => sum + item.jumlah, 0),
        totalPrice: (state) => state.items.reduce((sum, item) => sum + item.subtotal, 0),
    },
    actions: {
        addToCart(menu) {
            const existing = this.items.find(i => i.menu_id === menu.id);
            if (existing) {
                existing.jumlah++;
                existing.subtotal = existing.jumlah * existing.harga;
            } else {
                this.items.push({
                    menu_id: menu.id,
                    nama_menu: menu.nama_menu,
                    harga: menu.harga,
                    gambar: menu.gambar,
                    jumlah: 1,
                    subtotal: menu.harga
                });
            }
            this.saveCart();
        },
        incrementItem(menuId) {
            const item = this.items.find(i => i.menu_id === menuId);
            if (item) {
                item.jumlah++;
                item.subtotal = item.jumlah * item.harga;
                this.saveCart();
            }
        },
        decrementItem(menuId) {
            const item = this.items.find(i => i.menu_id === menuId);
            if (item) {
                if (item.jumlah > 1) {
                    item.jumlah--;
                    item.subtotal = item.jumlah * item.harga;
                } else {
                    this.removeItem(menuId);
                }
                this.saveCart();
            }
        },
        removeItem(menuId) {
            this.items = this.items.filter(i => i.menu_id !== menuId);
            this.saveCart();
        },
        clearCart() {
            this.items = [];
            this.saveCart();
        },
        saveCart() {
            localStorage.setItem('cart_items', JSON.stringify(this.items));
        }
    }
});
