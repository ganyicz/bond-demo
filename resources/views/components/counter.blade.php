<script setup>
    import { add, subtract } from '@/utils'

    mount((props: {
        step?: number
    }) => ({
        value: 0,
        increment() { this.value = add(this.value, props.step || 1) },
        decrement() { this.value = subtract(this.value, props.step || 1) },
    }))
</script>
 
<div {{ $attributes }} x-modelable="value">
    <button x-on:click="decrement">-</button>
    <span x-text="value"></span>
    <button x-on:click="increment">+</button>
</div>
