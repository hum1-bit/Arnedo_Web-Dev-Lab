'use client';

import { useState } from 'react';
import { Pokemon } from '../lib/pokeapi';
import PokemonCard from './PokemonCard';

export default function Pokedex({ initialData }: { initialData: Pokemon[] }) {
  const [search, setSearch] = useState('');

  // search bar filter
  const filteredPokemon = initialData.filter((pokemon) =>
    pokemon.name.toLowerCase().includes(search.toLowerCase())
  );

  return (
    <div className="w-full max-w-7xl mx-auto flex flex-col items-center">
      {/* Search Bar */}
      <div className="w-full max-w-md mb-10 sticky top-4 z-10">
        <input
          type="text"
          placeholder="Search for a Pokémon..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          className="w-full px-6 py-4 rounded-full border-2 border-gray-200 shadow-lg text-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all text-black"
        />
      </div>

      {/* Results Grid */}
      {filteredPokemon.length > 0 ? (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 w-full">
          {filteredPokemon.map((pokemon) => (
            <PokemonCard key={pokemon.id} pokemon={pokemon} />
          ))}
        </div>
      ) : (
        <div className="text-xl text-gray-500 font-semibold mt-10">
          No Pokémon found matching "{search}"
        </div>
      )}
    </div>
  );
}