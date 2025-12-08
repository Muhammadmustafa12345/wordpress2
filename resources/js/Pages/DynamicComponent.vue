<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import DynamicComponent from './DynamicComponent.vue';  // <-- Import here BEFORE usage

const project = ref({ components: [] });
const projectId = 1;

onMounted(async () => {
  const res = await axios.get(`/api/projects/${projectId}`);
  project.value = res.data;
});

async function updateComponentConfig(componentId, newConfigValue) {
  const comp = project.value.components.find(c => c.id === componentId);
  if (!comp) return;

  comp.config.value = newConfigValue;

  try {
    await axios.put(`/api/components/${componentId}`, {
      config: comp.config,
    });
  } catch (error) {
    console.error('Failed to update component config:', error);
  }
}
</script>
