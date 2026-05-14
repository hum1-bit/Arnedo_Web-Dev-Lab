export interface Pokemon {
  id: number;
  name: string;
  image: string;
  height: number;
  weight: number;
  types: string[];
}

export async function getPokemonList(limit = 151): Promise<Pokemon[]> {
  const res = await fetch(`https://pokeapi.co/api/v2/pokemon?limit=${limit}`);
  const data = await res.json();

  const promises = data.results.map(async (pokemon: { url: string }) => {
    const res = await fetch(pokemon.url);
    return res.json();
  });

  const detailedResults = await Promise.all(promises);

  return detailedResults.map((p: any) => ({
    id: p.id,
    name: p.name,
    image: p.sprites.other['official-artwork'].front_default, 
    height: p.height,
    weight: p.weight,
    types: p.types.map((t: any) => t.type.name),
  }));
}