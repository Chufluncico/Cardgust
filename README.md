# Cardgust

Cardgust es una plataforma para la creación de cartas
personalizadas para juegos de mesa.

Proyecto desarrollado con Laravel.

## Componentes Blade

<x-elements.project-card />

| Prop      | Descripcion     |
| ------------- | ------------- |
| icon | Si se le pasa un valor, llama a flux:icon |
| icon:variant | pasa variant a flux:icon. Opciones: outline, solid, mini, micro. Default: mini. |
| icon:class | pasa la propiedad class a flux:icon |
| href | pasa el enlace |
| size | pasa el tamaño a flux:card. Opciones: lg, md, sm. Default: md |

## Estructura del mazo

{
  "canvas": {
    "width": 744,
    "height": 1039,
    "background": "#f6d32d"
  },
  "fields": [
    {
      "key": "text_18886c62-0e80-441c-bf49-4821c72a2c2d",
      "type": "text",
      "label": "Familia",
      "style": {
        "h": 41,
        "w": 450,
        "x": 177,
        "y": 71,
        "z": 1
      },
      "options": {
        "align": "center",
        "color": "#986a44",
        "fontSize": "29"
      },
      "visible": true
    },
    {
      "key": "text_b158445a-6142-49e6-ae5a-e42857493c78",
      "type": "text",
      "label": "Titulo",
      "style": {
        "h": 52,
        "w": 510,
        "x": 181,
        "y": 5,
        "z": 1
      },
      "options": {
        "align": "center",
        "color": "#813d9c",
        "fontSize": "40"
      },
      "visible": true
    },
    {
      "key": "image_bbb70ea5-3b17-430b-aede-6c2f309c2a80",
      "type": "image",
      "label": "Image",
      "style": {
        "h": 1039,
        "w": 744,
        "x": 0,
        "y": 0,
        "z": 0
      },
      "options": {
        "fit": "cover",
        "src": "https://i.imgur.com/BHUDMZ3.jpeg",
        "opacity": 100,
        "borderRadius": 0
      },
      "visible": true
    }
  ],
  "version": 1
}


# CardGust — Contexto rápido

- Laravel 12 + Livewire + Volt + Flux
- Dominio: Proyectos → Mazos → Cartas
- El mazo define estructura (schema JSON completo)
- La carta copia el schema del mazo (default → value)
- No se usan overrides
- Autorización con Policies sobre Proyecto



