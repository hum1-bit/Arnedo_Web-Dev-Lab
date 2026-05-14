import { getPokemonList } from '../lib/pokeapi';
import Pokedex from '../components/Pokedex';

export default async function Home() {
  // Fetch the first 151 Pokémon (Generation 1) 
  // sir nag lag ang aking laptop kapag hanggang gen 5 and above haysss...
  const pokemonList = await getPokemonList(151);

  return (
    <main className="min-h-screen bg-gray-50 p-8 font-sans">
      <header className="text-center mb-12 mt-8">
        <h1 className="text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
          Next.js <span className="text-red-500">Pokédex</span>
        </h1>
        <p className="text-gray-500 text-lg">
          Search and explore the original 151 Pokémon.
        </p>
      </header>

      <Pokedex initialData={pokemonList} />
    </main>
  );
}