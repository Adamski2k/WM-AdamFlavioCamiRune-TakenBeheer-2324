<template>
    <div>
      <h1>Groepen</h1>
      <ul>
        <li v-for="groep in groepen" :key="groep.groep_id">
          {{ groep.name }}
        </li>
      </ul>
    </div>
  </template>
  
  <script>
  export default {
    name: 'GroepenVoorstellen',
    data() {
      return {
        groepen: [
          { groep_id: 1, name: 'Groep 1' },
          { groep_id: 2, name: 'Groep 2' },
        ]
      };
    }
  };
  </script>
  