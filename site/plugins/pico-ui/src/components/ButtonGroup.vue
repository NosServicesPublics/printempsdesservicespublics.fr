<template>
  <div class="k-block-type-button-group-container" @click="open">
    <template v-if="!content.buttons.length">
      <div class="k-block-type-button-group-container__empty">
        Cliquez ici pour ajouter un bouton
      </div>
    </template>
    <template v-else>
      <div
        v-for="button in content.buttons"
        :key="button.id"
        class="k-block-type-button-group-container__button"
        :class="buttonClasses" :style="getButtonStyle(button)"
      >
        {{ button.content.label }}
      </div>
    </template>
  </div>
</template>

<script>
const mainColor = '#E94350';
export default {
  computed: {
    buttonClasses() {
      return [
        'k-block-type-button',
        this.content.size ? `k-block-type-button-${this.content.size}` : '',
        this.content.style ? `k-block-type-button-${this.content.style}` : '',
      ].filter(Boolean).join(' ');
    },
    labelField() {
      return this.field('label');
    }
  },
  methods: {
    getButtonStyle(button) {
      return {
        backgroundColor: button.content.style === 'outline' ? 'transparent' : mainColor,
        color: button.content.style === 'outline' ? mainColor : '#ffffff',
        borderColor: button.content.style === 'outline' ? mainColor : 'transparent'
      };
    },
  }
};
</script>
<style lang="scss">
.k-block-type-button-group-container {
  display: flex;
  flex-wrap: wrap;
  cursor: pointer;
  gap: 0.5rem;
}

.k-block-type-button-group-container__empty {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
  font-size: 1rem;
  color: #999;
  border: dashed 1px #ccc;
  border-radius: 0.5rem;
  padding: 1rem;
}

.k-block-type-button-group-container__button {
  flex: 1 1 calc(50% - 0.25rem);
  font-size: 1rem;
  padding: 1em 1.5em;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: .5rem;
  border: 2px solid transparent;
}

.k-block-type-button-group-container__button.k-block-type-button-outline {
  background-color: transparent;
  color: mainColor;
  border-color: mainColor;
}

.k-block-type-button-group-container__button-small {
  font-size: 0.875rem;
}

.k-block-type-button-group-container__button-large {
  font-size: 1.25rem;
}

</style>