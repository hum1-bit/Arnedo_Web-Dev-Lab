import Image from 'next/image';
import { Pokemon } from '../lib/pokeapi';

const typeColors: Record<string, string> = {
  normal: 'bg-gray-400',
  fire: 'bg-red-500',
  water: 'bg-blue-500',
  grass: 'bg-green-500',
  electric: 'bg-yellow-400',
  ice: 'bg-blue-300',
  fighting: 'bg-red-700',
  poison: 'bg-purple-500',
  ground: 'bg-yellow-600',
  flying: 'bg-indigo-400',
  psychic: 'bg-pink-500',
  bug: 'bg-green-600',
  rock: 'bg-yellow-800',
  ghost: 'bg-purple-700',
  dragon: 'bg-indigo-700',
  dark: 'bg-gray-800',
  steel: 'bg-gray-500',
  fairy: 'bg-pink-300',
};

export default function PokemonCard({ pokemon }: { pokemon: Pokemon }) {
  const mainType = pokemon.types[0];
  const cardColor = typeColors[mainType] || 'bg-gray-500';

  return (
    <div className={`relative rounded-2xl shadow-lg p-5 text-white capitalize overflow-hidden transition-transform hover:scale-105 hover:shadow-2xl ${cardColor}`}>
      <div className="flex justify-between items-center mb-4">
        <h2 className="text-2xl font-bold tracking-wider">{pokemon.name}</h2>
        <span className="font-bold bg-white/20 px-2 py-1 rounded-lg shadow-inner">
          #{String(pokemon.id).padStart(3, '0')}
        </span>
      </div>

      <div className="bg-white/20 rounded-xl p-6 flex justify-center mb-4 backdrop-blur-md border border-white/30 shadow-inner min-h-[200px]">
        <Image 
          src={pokemon.image} 
          alt={pokemon.name} 
          width={200} 
          height={200} 
          className="drop-shadow-2xl"
          priority
        />
      </div>

      <div className="flex gap-2 mb-5 justify-center">
        {pokemon.types.map(type => (
          <span key={type} className="px-4 py-1 bg-black/20 font-semibold rounded-full text-sm shadow-sm">
            {type}
          </span>
        ))}
      </div>

      <div className="grid grid-cols-2 gap-4 text-sm bg-black/20 rounded-xl p-3 shadow-inner">
        <div className="text-center border-r border-white/20">
          <div className="opacity-70 text-xs font-bold uppercase mb-1">Height</div>
          <div className="font-semibold">{pokemon.height / 10} m</div> 
        </div>
        <div className="text-center">
          <div className="opacity-70 text-xs font-bold uppercase mb-1">Weight</div>
          <div className="font-semibold">{pokemon.weight / 10} kg</div>
        </div>
      </div>
    </div>
  );
}