export default function offerteForm({ previewUrl, csrfToken, initial }) {
    return {
        ...initial,
        result: null,
        timer: null,
        requestId: 0,

        init() {
            ['machine_product_id', 'machine_quantity', 'beans_product_id', 'beans_kilograms', 'grind_type', 'payment_interval']
                .forEach((field) => this.$watch(field, () => this.queueCalculation()));
            this.queueCalculation();
        },

        queueCalculation() {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.calculate(), 250);
        },

        async calculate() {
            const requestId = ++this.requestId;
            const machineQuantity = parseInt(this.machine_quantity, 10);
            const beansKilograms = parseInt(this.beans_kilograms, 10);

            if (!this.machine_product_id || !this.beans_product_id || !this.grind_type || !(machineQuantity >= 1) || !(beansKilograms >= 1)) {
                this.result = null;
                return;
            }

            try {
                const response = await fetch(previewUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        machine_product_id: this.machine_product_id,
                        machine_quantity: machineQuantity,
                        beans_product_id: this.beans_product_id,
                        beans_kilograms: beansKilograms,
                        grind_type: this.grind_type,
                        payment_interval: this.payment_interval,
                    }),
                });

                if (requestId === this.requestId) {
                    this.result = response.ok ? await response.json() : null;
                }
            } catch {
                if (requestId === this.requestId) {
                    this.result = null;
                }
            }
        },

        money(value) {
            return new Intl.NumberFormat('nl-NL', { style: 'currency', currency: 'EUR' }).format(value);
        },
    };
}
